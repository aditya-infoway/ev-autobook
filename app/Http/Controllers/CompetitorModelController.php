<?php
namespace App\Http\Controllers;

use App\Models\Competitormodel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Validator;

class CompetitorModelController extends Controller
{

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        Competitormodel::create([
            'companyId' => $companyId,
            'competitorModelName' => $request->competitorModelName,
            'createdBy' => $companyId,
            'createdType' => 'Super Admin',
        ]);

        return response()->json(['success'=>'Any Competitor model test ride taken added successfully.']);
    }

    public function employeeStore(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
        $branchId = Session::get('branchId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        if($request->createdType == 'Branch' || $request->createdType == 'Main Branch'){
            $createdBy = $branchId;
        }else{
            $createdBy = $employeeId;
        }

        Competitormodel::create([
            'companyId' => $companyId,
            'competitorModelName' => $request->competitorModelName,
            'createdBy' => $createdBy,
            'createdType' => $request->createdType,
        ]);

        return response()->json(['success'=>'Any Competitor model test ride taken added successfully.']);
    }

    public function list(Request $request)
    {
        $companyId = Session::get('companyId');

        $rows = DB::table('competitormodel')
            ->select('id', 'competitorModelName')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->get();

        return response()->json($rows);
    }

    public function employeeList(Request $request)
    {
        $companyId = Session::get('company_id');

        $rows = DB::table('competitormodel')
            ->select('id', 'competitorModelName')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->get();

        return response()->json($rows);
    }
}