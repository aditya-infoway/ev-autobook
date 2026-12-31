<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\Country;
use App\Models\UserCompany;
use App\Models\CompanyYear;

class UsercompanyController extends Controller
{

    public function selectCompany()
    {
        $companyId = Session::get('company_id');

        if (! $companyId) {
            return redirect()->route('employee.login')->withErrors(['Please login first.']);
        }

        // Fetch data with LEFT JOIN
        $usercompany = DB::table('companyyear as cy')
            ->leftJoin('usercompany as uc', 'uc.id', '=', 'cy.usercompanyId')
            ->where('uc.companyId', $companyId)
            ->where('cy.delete', 0)
            ->where('cy.status', 0)
            ->select(
                'uc.id as usercompanyID',
                'uc.companyName',
                'uc.email',
                'cy.id as companyyearId',
                'cy.startDate',
                'cy.endDate'
            )
            ->orderBy('uc.companyName')
            ->get();

        return view('employee.select_company', compact('usercompany'));
    }

    public function selectYear(Request $request)
    {
        $roleId = Session::get('roleId');
        $companyyearId = $request->companyyearId;

        if (!$companyyearId) {
            return response()->json(['message' => 'Invalid year selected'], 400);
        }

        // Store selected financial year in session
        Session::put('companyyearId', $companyyearId);

        $roleRoutes = [
            2 => 'employee.salesmanager.dashboard',
            3 => 'employee.teamleader.dashboard',
            4 => 'employee.salesexecutive.dashboard',
            5 => 'employee.telecaller.dashboard',
            6 => 'employee.accountant.dashboard',
            7 => 'employee.cashier.dashboard',
            8 => 'employee.vehicleincharge.dashboard',
            9 => 'employee.accessoriesmanager.dashboard',
            10 => 'employee.rto.dashboard',
            11 => 'employee.hsrp.dashboard',
            13 => 'employee.mechanical.dashboard',
            14 => 'employee.advisor.dashboard',
            15 => 'employee.storemanager.dashboard',
            16 => 'employee.workshopmanager.dashboard',
            17 => 'employee.servicemanager.dashboard',
            18 => 'employee.hr.dashboard',
        ];

        if (!isset($roleRoutes[$roleId])) {
            abort(403);
        }

        return response()->json([
            'message' => 'Financial year selected successfully',
            'redirect' => route(\Illuminate\Support\Facades\Route::has($roleRoutes[$roleId])
                ? $roleRoutes[$roleId] : 'employee.policies.index')
        ]);
    }

}
