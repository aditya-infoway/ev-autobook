<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class FestivalController extends Controller
{
    public function index()
    {
        return view('pages.festival', ['types' => Festival::TYPES]);
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim((string) $request->input('search.value', ''));
        $year   = (int) $request->input('year', 0);

        $base = DB::table('festival as f')
            ->where('f.companyId', $companyId)
            ->where('f.delete', false);

        $total = (clone $base)->count();

        // year filter (saal ke beech wali holiday dono saal me dikhegi)
        if ($year > 0) {
            $base->where('f.from_date', '<=', "{$year}-12-31")
                 ->where('f.to_date', '>=', "{$year}-01-01");
        }

        if ($search !== '') {
            $base->where('f.name', 'like', "%{$search}%");
        }

        $filtered = (clone $base)->count();

        // key = datatable ka column index
        $columnsMap = [
            2 => 'f.name',
            3 => 'f.holiday_type',
            4 => 'f.from_date',
            5 => 'f.to_date',
            7 => 'f.is_paid',
            8 => 'f.status',
        ];
        $orderBy  = $columnsMap[(int) $request->input('order.0.column', 4)] ?? 'f.from_date';
        $orderDir = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $base->select('f.*')
            ->orderBy($orderBy, $orderDir)
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            $days = (int) date_diff(date_create($r->from_date), date_create($r->to_date))->days + 1;

            return [
                'encrypted_id' => Crypt::encryptString((string) $r->id),
                'name'         => $r->name,
                'holiday_type' => Festival::TYPES[$r->holiday_type] ?? $r->holiday_type,
                'from_date'    => date('d-m-Y', strtotime($r->from_date)),
                'to_date'      => date('d-m-Y', strtotime($r->to_date)),
                'days'         => $r->day_type === 'half' ? 0.5 : $days,
                'paid'         => $r->is_paid ? 'Paid' : 'Unpaid',
                'status'       => $r->status ? 'Active' : 'Inactive',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        [$data, $errors] = $this->validateFestival($request, $companyId);
        if ($errors) return response()->json(['errors' => $errors], 422);

        $data['companyId'] = $companyId;
        Festival::create($data);

        return response()->json(['success' => 'Festival added successfully.']);
    }

    public function edit($encryptedId)
    {
        $festival = $this->findFestival($encryptedId);
        if (! $festival) return response()->json(['error' => 'Not found'], 404);

        return response()->json(['id' => $encryptedId, 'data' => $festival]);
    }

    public function update(Request $request, $encryptedId)
    {
        $festival = $this->findFestival($encryptedId);
        if (! $festival) return response()->json(['error' => 'Not found'], 404);

        [$data, $errors] = $this->validateFestival($request, $festival->companyId, $festival->id);
        if ($errors) return response()->json(['errors' => $errors], 422);

        $festival->update($data);

        return response()->json(['success' => 'Festival updated successfully.']);
    }

    public function destroy($encryptedId)
    {
        $festival = $this->findFestival($encryptedId);
        if (! $festival) return response()->json(['error' => 'Not found'], 404);

        // TODO: agar is date range ki salary ban chuki hai to yahan delete block karo

        $festival->delete = true;
        $festival->save();

        return response()->json(['success' => 'Festival deleted successfully.']);
    }

    private function findFestival($encryptedId): ?Festival
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return null;

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return null;
        }

        return Festival::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();
    }

    // return: [data, errors]
    private function validateFestival(Request $request, $companyId, $ignoreId = null): array
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|min:2|max:150',
            'holiday_type' => ['required', Rule::in(array_keys(Festival::TYPES))],
            'from_date'    => 'required|date_format:Y-m-d',
            'to_date'      => 'required|date_format:Y-m-d|after_or_equal:from_date',
            'day_type'     => 'required|in:full,half',
            'is_paid'      => 'required|boolean',
            'description'  => 'nullable|string|max:500',
            'status'       => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return [null, $validator->errors()->toArray()];
        }

        $data = $validator->validated();

        if ($data['day_type'] === 'half' && $data['from_date'] !== $data['to_date']) {
            return [null, ['day_type' => ['Half day sirf ek din ke liye ho sakta hai.']]];
        }

        // same company me do active holidays ki date overlap na ho
        if ((int) $data['status'] === 1) {
            $clash = Festival::where('companyId', $companyId)
                ->where('delete', false)
                ->where('status', 1)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->whereDate('from_date', '<=', $data['to_date'])
                ->whereDate('to_date', '>=', $data['from_date'])
                ->first();

            if ($clash) {
                return [null, ['from_date' => ["In dates par '{$clash->name}' pehle se added hai."]]];
            }
        }

        return [$data, null];
    }
}