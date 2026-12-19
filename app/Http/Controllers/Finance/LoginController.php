<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance;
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
        return view('finance.signin');
    }

    // Handle login
    public function signin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $finance = Finance::where('email', $request->email)->where('delete', 0)->first();

        if (! $finance) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        $passwordOk = Hash::check($request->password, $finance->password);

        // fallback (NOT recommended)
        if (! $passwordOk && $request->password === $finance->password) {
            $passwordOk = true;
            Log::warning("Plain password used for finance ID {$finance->id}");
        }

        if (! $passwordOk) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }

        // SESSION STORE
        session([
            'company_id' => $finance->companyId,
            'financeId' => $finance->id,
            'financeName' => $finance->salesExecutiveName,
        ]);

        return redirect()->route('finance.select-company');

    }

    // Logout
    public function logout(Request $request)
    {
        session()->flush();
        return redirect()->route('signin.form');
    }
}
