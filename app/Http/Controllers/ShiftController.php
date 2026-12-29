<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ShiftController extends Controller
{
    public function index()
    {
        return view('pages.shift');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');

        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('shift as s')
            ->select([
                's.id',
                's.shiftCode',
                's.shiftName',
                's.shiftStartTime',
                's.shiftEndTime',
                's.breakStart',
                's.breakEnd',
                's.totalWorkingHours',
                's.halfDayWorkingHours',
                's.graceTime',
                's.shiftType',
                's.status',
            ])
            ->where('s.companyId', $companyId)
            ->where('s.delete', 0);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('s.shiftCode', 'like', "%{$search}%")
                    ->orWhere('s.shiftName', 'like', "%{$search}%")
                    ->orWhere('s.shiftType', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $rows = $base->orderBy('s.id', 'desc')
            ->offset($start)
            ->limit($length)
            ->get();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');

        if (!$companyId) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'shiftCode' => 'nullable|string|max:50',
            'shiftName' => 'required|string|max:150',
            'shiftStartTime' => 'required|date_format:H:i',
            'shiftEndTime' => 'required|date_format:H:i',
            'breakStart' => 'nullable|date_format:H:i',
            'breakEnd' => 'nullable|date_format:H:i',
            'totalWorkingHours' => 'required|numeric|min:0',
            'halfDayWorkingHours' => 'nullable|numeric|min:0|max:999.99',
            'graceTime' => 'required|integer|min:0',
            'shiftType' => 'required|in:Fixed,Flexible',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $shift = new Shift();

        $shift->companyId = $companyId;
        $shift->shiftCode = $request->shiftCode;
        $shift->shiftName = $request->shiftName;
        $shift->shiftStartTime = $request->shiftStartTime;
        $shift->shiftEndTime = $request->shiftEndTime;
        $shift->breakStart = $request->breakStart;
        $shift->breakEnd = $request->breakEnd;
        $shift->totalWorkingHours = $request->totalWorkingHours;
        $shift->graceTime = $request->graceTime;
        $shift->shiftType = $request->shiftType;
        $shift->status = $request->status;
        $shift->delete = 0;

        $shift->halfDayWorkingHours = $request->halfDayWorkingHours;

        $shift->save();

        return response()->json([
            'status' => true,
            'message' => 'Shift saved successfully.'
        ]);
    }

    public function edit($id)
    {
        $companyId = Session::get('companyId');

        if (!$companyId) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $shift = Shift::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$shift) {
            return response()->json([
                'status' => false,
                'message' => 'Shift not found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $shift
        ]);
    }

    public function update(Request $request, $id)
    {
        $companyId = Session::get('companyId');

        if (!$companyId) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'shiftCode' => 'nullable|string|max:50',
            'shiftName' => 'required|string|max:150',
            'shiftStartTime' => 'required|date_format:H:i',
            'shiftEndTime' => 'required|date_format:H:i',
            'breakStart' => 'nullable|date_format:H:i',
            'breakEnd' => 'nullable|date_format:H:i',
            'totalWorkingHours' => 'required|numeric|min:0',
            'halfDayWorkingHours' => 'nullable|numeric|min:0|max:999.99',
            'graceTime' => 'required|integer|min:0',
            'shiftType' => 'required|in:Fixed,Flexible',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $shift = Shift::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$shift) {
            return response()->json([
                'status' => false,
                'message' => 'Shift not found.'
            ], 404);
        }

        $shift->shiftCode = $request->shiftCode;
        $shift->shiftName = $request->shiftName;
        $shift->shiftStartTime = $request->shiftStartTime;
        $shift->shiftEndTime = $request->shiftEndTime;
        $shift->breakStart = $request->breakStart;
        $shift->breakEnd = $request->breakEnd;
        $shift->totalWorkingHours = $request->totalWorkingHours;
        $shift->graceTime = $request->graceTime;
        $shift->shiftType = $request->shiftType;
        $shift->status = $request->status;

        $shift->halfDayWorkingHours = $request->halfDayWorkingHours;

        $shift->save();

        return response()->json([
            'status' => true,
            'message' => 'Shift updated successfully.'
        ]);
    }
}
