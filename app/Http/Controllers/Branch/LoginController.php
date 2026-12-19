<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\UserCompany;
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
        return view('branch.signin');
    }

    // Handle login
    public function signin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $branch = Branch::where('email', $request->email)->where('delete', 0)->first();

        if (! $branch) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        $passwordOk = Hash::check($request->password, $branch->password);

        // fallback (NOT recommended)
        if (! $passwordOk && $request->password === $branch->password) {
            $passwordOk = true;
            Log::warning("Plain password used for branch ID {$branch->id}");
        }

        if (! $passwordOk) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }

        $companyData = Company::where('id', $branch->companyId)->first();

        $usercompany = UserCompany::where('companyId', $branch->companyId)->first();

        $branchType = strtolower($branch->branchType);

        // SESSION STORE
        session([
            'company_id' => $branch->companyId,
            'branchId' => $branch->id,
            'branchName' => $branch->branchName,
            'app_mode' => $branchType,
            'chassisApprovalSetting' => $usercompany->chassisApprovalSetting,
        ]);

        return redirect()->route('branch.select-company');

    }

    // Logout
    public function logout(Request $request)
    {
        session()->flush();
        return redirect()->route('signin.form');
    }
}
