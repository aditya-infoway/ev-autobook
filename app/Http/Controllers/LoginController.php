<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\UserCompany;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LoginController extends Controller
{
    // Show signin form
    public function showSigninForm()
    {
        return view('signin'); // your file: resources/views/login.blade.php
    }

    // Handle signin POST
    public function signinOld(Request $request)
    {
        $request->validate([
            'gmail'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Find company by email (gmail)
        $company = Company::where('gmail', $request->gmail)->where('delete', 0)->first();

        if (! $company) {
            return back()->withErrors(['gmail' => 'Email not found.'])->withInput();
        }

        // Check expiry date before password check
        if (!empty($company->expiryDate)) {
            $expiryDate = Carbon::parse($company->expiryDate);
            $today = Carbon::today();

            if ($expiryDate->lt($today)) { // expired if expiryDate < today
                return back()->withErrors([
                    'gmail' => 'Your account has expired on ' . $expiryDate->format('d-M-Y') . '. Please contact admin.'
                ])->withInput();
            }
        }

        // Password check
        $passwordOk = false;

        if (Hash::check($request->password, $company->password)) {
            $passwordOk = true;
        }

        // fallback for plain-text (not recommended)
        if (! $passwordOk && $request->password === $company->password) {
            $passwordOk = true;
            Log::warning("Company (id: {$company->id}) has plain-text password.");
        }

        if (! $passwordOk) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        // ✅ Successful login
        Session::put('companyId', $company->id);
        Session::put('companyName', $company->companyName ?? $company->gmail);

        /*
        |--------------------------------------------------------------------------
        | MODE LOGIC (IMPORTANT PART)
        |--------------------------------------------------------------------------
        */

        $modules = array_map('trim', explode(',', $company->moduleType));
        $modules = array_map('strtolower', $modules);

        if (in_array('sales', $modules) && in_array('workshop', $modules)) {
            Session::put('allow_switch', true);
            Session::put('app_mode', 'sales');
        } else {
            Session::put('allow_switch', false);
            Session::put('app_mode', $modules[0]);
        }

        $request->session()->regenerate();

        return redirect()->route('select-company');
    }

    public function signin(Request $request)
    {
        $request->validate([
            'roleName' => 'required|string',
            'gmail'    => 'required|email',
            'password' => 'required|string',
        ]);

        $role = $request->roleName;

        // Role ke hisab se redirect karo
        switch ($role) {
            case 'Branch':
                return $this->loginAsBranch($request);
            case 'Employee':
                return $this->loginAsEmployee($request);
            case 'Finance':
                return $this->loginAsFinance($request);
            case 'Broker':
                return $this->loginAsBroker($request);
            case 'Super Admin':
            default:
                return $this->loginAsSuperAdmin($request);
        }
    }

    private function loginAsSuperAdmin(Request $request)
    {
        $company = \App\Models\Company::where('gmail', $request->gmail)
                    ->where('delete', 0)->first();

        if (!$company) {
            return back()->withErrors(['gmail' => 'Email not found.'])->withInput();
        }

        if (!empty($company->expiryDate)) {
            $expiryDate = \Carbon\Carbon::parse($company->expiryDate);
            if ($expiryDate->lt(\Carbon\Carbon::today())) {
                return back()->withErrors([
                    'gmail' => 'Account expired on ' . $expiryDate->format('d-M-Y') . '. Contact admin.'
                ])->withInput();
            }
        }

        if (!$this->checkPassword($request->password, $company->password, 'company', $company->id)) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        Session::put('companyId', $company->id);
        Session::put('companyName', $company->companyName ?? $company->gmail);

        $modules = array_map('trim', explode(',', $company->moduleType));
        $modules = array_map('strtolower', $modules);

        if (in_array('sales', $modules) && in_array('workshop', $modules)) {
            Session::put('allow_switch', true);
            Session::put('app_mode', 'sales');
        } else {
            Session::put('allow_switch', false);
            Session::put('app_mode', $modules[0]);
        }

        $request->session()->regenerate();
        return redirect()->route('select-company');
    }

    private function loginAsBranch(Request $request)
    {
        $branch = \App\Models\Branch::where('email', $request->gmail)
                    ->where('delete', 0)->first();

        if (!$branch) {
            return back()->withErrors(['gmail' => 'Email not found.'])->withInput();
        }

        if (!$this->checkPassword($request->password, $branch->password, 'branch', $branch->id)) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        $usercompany = UserCompany::where('companyId', $branch->companyId)->first();

        session([
            'company_id' => $branch->companyId,
            'branchId'   => $branch->id,
            'branchName' => $branch->branchName,
            'app_mode'   => strtolower($branch->branchType),
            'chassisApprovalSetting' => $usercompany->chassisApprovalSetting,
        ]);

        $request->session()->regenerate();

        if($branch->branchCategory == 'Main Branch'){
            return redirect()->route('main-branch.select-company');
        }else{
            return redirect()->route('branch.select-company');
        }
    }

    private function loginAsEmployee(Request $request)
    {
        $employee = \App\Models\Employee::where('email', $request->gmail)
                    ->where('delete', 0)->first();

        if (!$employee) {
            return back()->withErrors(['gmail' => 'Email not found.'])->withInput();
        }

        if (!$this->checkPassword($request->password, $employee->password, 'employee', $employee->id)) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        $usercompany = UserCompany::where('companyId', $employee->companyId)->first();

        session([
            'company_id'   => $employee->companyId,
            'employeeId'   => $employee->id,
            'branchId'     => $employee->branchId,
            'roleId'       => $employee->roleId,
            'employeeName' => $employee->name,
            'chassisApprovalSetting' => $usercompany->chassisApprovalSetting,
        ]);

        $request->session()->regenerate();
        return redirect()->route('employee.select-company');
    }

    private function loginAsFinance(Request $request)
    {
        $finance = \App\Models\Finance::where('email', $request->gmail)
                    ->where('delete', 0)->first();

        if (!$finance) {
            return back()->withErrors(['gmail' => 'Email not found.'])->withInput();
        }

        if (!$this->checkPassword($request->password, $finance->password, 'finance', $finance->id)) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        session([
            'company_id'  => $finance->companyId,
            'financeId'   => $finance->id,
            'financeName' => $finance->salesExecutiveName,
        ]);

        $request->session()->regenerate();
        return redirect()->route('finance.select-company');
    }

    private function loginAsBroker(Request $request)
    {
        $broker = \App\Models\Broker::where('email', $request->gmail)
                    ->where('delete', 0)->first();

        if (!$broker) {
            return back()->withErrors(['gmail' => 'Email not found.'])->withInput();
        }

        if (!$this->checkPassword($request->password, $broker->password, 'broker', $broker->id)) {
            return back()->withErrors(['password' => 'Invalid password.'])->withInput();
        }

        session([
            'company_id' => $broker->companyId,
            'brokerId'   => $broker->id,
            'brokerName' => $broker->brokerName,
        ]);

        $request->session()->regenerate();
        return redirect()->route('broker.select-company');
    }

    // Password check helper
    private function checkPassword(string $input, string $stored, string $type, int $id): bool
    {
        if (Hash::check($input, $stored)) {
            return true;
        }
        // Plain-text fallback (legacy)
        if ($input === $stored) {
            Log::warning("Plain-text password used for {$type} ID {$id}");
            return true;
        }
        return false;
    }

    // Logout
    public function logout(Request $request)
    {
        // use the same keys we wrote on login
        Session::forget(['companyId', 'companyName']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('signin.form')->with('status', 'Logged out successfully.');
    }

}
