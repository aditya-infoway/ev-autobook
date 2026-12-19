<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\EmployeeInterview;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class EmployeeInterviewController extends Controller
{
    public function index()
    {
        $countries = Country::orderByRaw("name = 'India' DESC")
                    ->orderBy('name', 'ASC')
                    ->get();

        return view('employee.hr.employee_interview', compact('countries'));
    }

    public function getData(Request $request)
    {
        // $companyId = Session::get('company_id');
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        
        // 1. Get the custom filters
        $filterName = trim($request->input('name', ''));
        $filterStatus = trim($request->input('status', ''));

        $base = DB::table('employeeinterview as e')
            ->leftJoin('country as c', 'e.countryId', '=', 'c.id')
            ->leftJoin('state as s', 'e.stateId', '=', 's.id')
            ->leftJoin('city as ci', 'e.cityId', '=', 'ci.id')
            ->select([
                'e.id', 'e.name', 'e.mobileNo', 'e.email', 'e.address', 'e.status', 'e.resume',
                'c.name as countryName', 's.stateName', 'ci.cityName'
            ])
            ->where('e.companyId', $companyId)
            ->where('e.delete', 0);

        $total = (int) $base->count();

        // 2. Apply Global Search (from the Search employees... bar)
        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('e.name', 'like', "%{$search}%")
                  ->orWhere('e.mobileNo', 'like', "%{$search}%")
                  ->orWhere('e.email', 'like', "%{$search}%")
                  ->orWhere('e.status', 'like', "%{$search}%");
            });
        }

        // 3. Apply Custom Filters (from the Filter button)
        if ($filterName !== '') {
            $base->where('e.name', 'like', "%{$filterName}%");
        }
        if ($filterStatus !== '') {
            $base->where('e.status', $filterStatus);
        }

        $filtered = (int) $base->count();

        $rows = $base->orderBy('e.id', 'desc')
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function($r){
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }
            
            $resumeUrl = $r->resume ? asset($r->resume) : null;

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'name' => $r->name,
                'mobileNo' => $r->mobileNo,
                'email' => $r->email,
                'address' => $r->address,
                'status' => $r->status,
                'countryName' => $r->countryName,
                'stateName' => $r->stateName,
                'cityName' => $r->cityName,
                'resume' => $resumeUrl,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        // $companyId = Session::get('company_id');
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'mobileNo'  => 'required|digits:10',
            'email'     => 'required|email|max:250',
            'countryId' => 'required|integer',
            'stateId'   => 'required|integer',
            'cityId'    => 'required|integer',
            'address'   => 'required|string',
            'status'    => 'required|string|max:30',
            'resume'    => 'nullable|file|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png|max:5120',
        ]);

        $data = $request->only([
            'name', 'mobileNo', 'email', 'countryId', 'stateId', 'cityId', 'address', 'status'
        ]);


        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/employee_interview'), $filename);
            $data['resume'] = 'upload/employee_interview/' . $filename;
        }
        $data['companyId'] = $companyId;
        EmployeeInterview::create($data);

        return response()->json(['success' => 'Interview added successfully.']);
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        // $companyId = Session::get('company_id');
        $companyId = Session::get('companyId');
        $interview = EmployeeInterview::where('id', $id)->where('companyId', $companyId)->where('delete', 0)->first();
        
        if (!$interview) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $interview
        ]);
    }

    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        // $companyId = Session::get('company_id');
        $companyId = Session::get('companyId');
        $interview = EmployeeInterview::where('id', $id)->where('companyId', $companyId)->where('delete', 0)->first();
        
        if (!$interview) return response()->json(['error' => 'Not found'], 404);

        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'mobileNo'  => 'required|digits:10',
            'email'     => 'required|email|max:250',
            'countryId' => 'required|integer',
            'stateId'   => 'required|integer',
            'cityId'    => 'required|integer',
            'address'   => 'required|string',
            'status'    => 'required|string|max:30',
            'resume' => 'nullable|file|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png|max:5120',
        ]);

        $data = $request->only([
            'name', 'mobileNo', 'email', 'countryId', 'stateId', 'cityId', 'address', 'status'
        ]);

        if ($request->hasFile('resume')) {
            if ($interview->resume && file_exists(public_path($interview->resume))) {
                unlink(public_path($interview->resume)); // Delete old file
            }
            $file = $request->file('resume');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/employee_interview'), $filename);
            $data['resume'] = 'upload/employee_interview/' . $filename;
        }

        $interview->fill($data);
        $interview->save();

        return response()->json(['success' => 'Interview updated successfully.']);
    }
}