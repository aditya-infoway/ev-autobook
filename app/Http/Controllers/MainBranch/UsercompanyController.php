<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class UsercompanyController extends Controller
{

    public function selectCompany()
    {
        $companyId = Session::get('company_id');

        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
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

        return view('mainbranch.select_company', compact('usercompany'));
    }

    public function selectYear(Request $request)
    {
        $companyyearId = $request->companyyearId;

        if (!$companyyearId) {
            return response()->json(['message' => 'Invalid year selected'], 400);
        }

        // Store selected financial year in session
        Session::put('companyyearId', $companyyearId);

        return response()->json([
            'message' => 'Financial year selected successfully',
            'redirect' => route('main-branch.select-role')
        ]);
    }

    public function selectRole()
    {

        return view('mainbranch.select_role');
    }

    public function setRole(Request $request)
    {
        $request->validate([
            'role' => 'required'
        ]);

        Session::put('role', $request->role);

        return response()->json([
            'status' => true,
            'redirect' => route('main-branch.dashboard')
        ]);
    }

}
