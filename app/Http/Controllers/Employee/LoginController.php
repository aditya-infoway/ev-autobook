<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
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
        return view('employee.signin');
    }

    // Handle login
    public function signin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $employee = Employee::where('email', $request->email)->where('delete', 0)->first();

        if (! $employee) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        $passwordOk = Hash::check($request->password, $employee->password);

        // fallback (NOT recommended)
        if (! $passwordOk && $request->password === $employee->password) {
            $passwordOk = true;
            Log::warning("Plain password used for employee ID {$employee->id}");
        }

        if (! $passwordOk) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }

        $usercompany = UserCompany::where('companyId', $employee->companyId)->first();

        // SESSION STORE
        session([
            'company_id' => $employee->companyId,
            'employeeId' => $employee->id,
            'branchId' => $employee->branchId,
            'roleId' => $employee->roleId,
            'employeeName' => $employee->name,
            'chassisApprovalSetting' => $usercompany->chassisApprovalSetting,
        ]);

        return redirect()->route('employee.select-company');

    }

    // Logout
    public function logout(Request $request)
    {
        session()->flush();
        return redirect()->route('signin.form');
    }
}
