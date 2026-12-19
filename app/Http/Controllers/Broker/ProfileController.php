<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Broker;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function index()
    {
        // Get session data
        $brokerId = Session::get('brokerId');

        $broker = Broker::where('id', $brokerId)->first();

        // If company not found
        if (! $broker) {
            return redirect()->route('broker.logout')->withErrors(['Company not found.']);
        }

        // Return edit view
        return view('broker.profile', compact('broker'));
    }

    public function update(Request $request)
    {
        $brokerId = Session::get('brokerId');

        if (!$brokerId) {
            return response()->json([
                'status' => false,
                'message' => 'Company session expired'
            ], 401);
        }

        // Update Company
        $broker = Broker::find($brokerId);

        if (!$broker) {
            return response()->json([
                'status' => false,
                'message' => 'Broker not found'
            ], 404);
        }

        $logoPath = $broker->logo;

        if ($request->hasFile('logo')) {

            // Old image delete
            if (!empty($broker->logo) && file_exists(public_path($broker->logo))) {
                unlink(public_path($broker->logo));
            }

            $file = $request->file('logo');

            $fileName = time().'_'.$file->getClientOriginalName();

            $destinationPath = 'upload/broker_logo';

            $file->move(public_path($destinationPath), $fileName);

            // Database me full path save hoga
            $logoPath = $destinationPath.'/'.$fileName;
        }

        $broker->update([
            'brokerName'      => $request->brokerName,
            'mobileNo'        => $request->mobileNo,
            'email'           => $request->email,
            'GSTNo'           => $request->GSTNo,
            'panNo'           => $request->panNo,
            'city'            => $request->city,
            'address'         => $request->address,
            'logo'            => $logoPath
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully'
        ]);
    }


}