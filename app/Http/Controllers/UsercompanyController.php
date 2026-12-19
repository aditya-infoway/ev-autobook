<?php

namespace App\Http\Controllers;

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

    public function createCompany()
    {
        $companyId = Session::get('companyId');

        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
        }

        $countries = Country::orderBy('name')->get();

        return view('pages.create_company', compact('countries'));
    }

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');

        try {
            $start = Carbon::createFromFormat('d-m-Y', $request->startDate)->format('Y-m-d');
            $end   = Carbon::createFromFormat('d-m-Y', $request->endDate)->format('Y-m-d');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid date format (expected d-m-Y)'], 422);
        }

        DB::beginTransaction();
        try {
            $companyData = $request->only([
                'companyName','natureOfBusiness','taxSystem','address1','address2',
                'city','pinCode','countryId','stateId','cityId','mobileNo','phoneNo','email',
                'website','dateFormat','GSTNo','VATNo','panNoOrPin','TANNo','cin','DLNo1','DLNo2',
                'dealsIn','accountNumber','accountHolderName','bankName','ifscCode','termsCondition',
                'quotationMessage','docketMessage','dealerCode','dealerLocation'
            ]);
            $companyData['companyId'] = $companyId;

            $company = UserCompany::create($companyData);

            $yearData = [
                'usercompanyId' => $company->id,
                'startDate' => $start,
                'endDate'   => $end,
            ];
            CompanyYear::create($yearData);

            DB::commit();

            return redirect()->route('select-company');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Company store error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Save failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // EDIT FORM
    public function edit()
    {
        // Get session data
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        // If company or year not selected → redirect to select-company
        if (! $companyId || ! $companyyearId) {
            return redirect()->route('select-company')->withErrors(['Please select company and year first.']);
        }

        // Fetch company using companyId from usercompany table
        $company = Usercompany::where('companyId', $companyId)->first();

        // If company not found
        if (! $company) {
            return redirect()->route('select-company')->withErrors(['Company not found.']);
        }

        // Load countries list
        $countries = Country::all();

        // Return edit view
        return view('pages.edit_company', compact('company', 'countries'));
    }

    // UPDATE COMPANY
    public function update(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        if (!$companyId || !$companyyearId) {
            return redirect()->route('select-company')->withErrors(['Please select company and year first.']);
        }

        $company = Usercompany::where('companyId', $companyId)->firstOrFail();

        // Handle image upload
        if ($request->hasFile('logoImages')) {

            // Delete old image (optional)
            if ($company->logoImages && file_exists(public_path('company_logo/'.$company->logoImages))) {
                unlink(public_path('company_logo/'.$company->logoImages));
            }

            $file = $request->file('logoImages');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Move file to folder
            $file->move(public_path('company_logo'), $filename);

            // Save file name to database
            $company->logoImages = $filename;
        }

        $company->fill($request->except('logoImages'));
        $company->save();

        return response()->json(['message' => 'Company updated successfully']);
    }

    public function selectCompany()
    {
        $companyId = Session::get('companyId');

        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
        }

        // Fetch data with LEFT JOIN
        $usercompany = DB::table('companyyear as cy')
            ->leftJoin('usercompany as uc', 'uc.id', '=', 'cy.usercompanyId')
            ->where('uc.companyId', $companyId)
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

        return view('select_company', compact('usercompany'));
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
            'redirect' => route('select-role')
        ]);
    }

    public function selectRole()
    {

        return view('select_role');
    }

    public function setRole(Request $request)
    {
        $request->validate([
            'role' => 'required'
        ]);

        Session::put('role', $request->role);

        return response()->json([
            'status' => true,
            'redirect' => route('dashboard')
        ]);
}
    

}
