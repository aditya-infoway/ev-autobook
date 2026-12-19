<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Broker;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;


class LoginController extends Controller
{
    // Show login form
    public function showSigninForm()
    {
        return view('broker.signin');
    }

    // Handle login
    public function signin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $broker = Broker::where('email', $request->email)->where('delete', 0)->first();

        if (! $broker) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        $passwordOk = Hash::check($request->password, $broker->password);

        // fallback (NOT recommended)
        if (! $passwordOk && $request->password === $broker->password) {
            $passwordOk = true;
            Log::warning("Plain password used for branch ID {$broker->id}");
        }

        if (! $passwordOk) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }

        // SESSION STORE
        session([
            'company_id' => $broker->companyId,
            'brokerId' => $broker->id,
            'brokerName' => $broker->brokerName,
        ]);

        return redirect()->route('broker.select-company');

    }

    // Logout
    public function logout(Request $request)
    {
        session()->flush();
        return redirect()->route('signin.form');
    }
}
