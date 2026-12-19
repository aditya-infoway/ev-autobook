<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index()
    {
        return view('branch.service');
    }

    // datatable / AJAX list
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = Service::from('service as s')   // your table name is `service`
            ->leftJoin('models as m', 's.modelsId', '=', 'm.id')
            ->select([
                's.id',
                's.modelsId',
                'm.modelName',
                DB::raw("DATE_FORMAT(s.created, '%d-%m-%Y') as created") // <-- use v.created
            ])
            ->where('s.companyId', $companyId)
            ->where('s.delete', false)
            ->select([
                DB::raw('MIN(s.id) as id'),               // one sample id for each group
                's.modelsId',
                'm.modelName',
                DB::raw("DATE_FORMAT(MAX(s.created), '%d-%m-%Y') as created"), // latest creation
                DB::raw('COUNT(s.id) as service_count'),  // total services per model
            ])
            ->groupBy('s.modelsId', 'm.modelName');

        $total = $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%");
            });
        }

        $filtered = $base->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'s.id',1=>'m.modelsId',2=>'m.modelName'];
        $orderBy = $columnsMap[$orderIndex] ?? 's.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string)$r->modelsId);
            } catch (\Exception $e) {
                $enc = (string)$r->modelsId;
            }
            return [
                'id' => $r->id,
                'encrypted_modelsId' => $enc,
                'modelsId' => $r->modelsId,
                'modelName' => $r->modelName ?? '',
                'created' => $r->created,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => (int)$total,
            'recordsFiltered' => (int)$filtered,
            'data' => $data,
        ]);
    }

    public function byModel($modelId)
    {
        $companyId = Session::get('company_id');

        $services = Service::where('modelsId', $modelId)
                    ->where('companyId', $companyId)
                    ->where('delete', false)   // keep your existing soft-delete flag condition
                    ->orderBy('serviceNo')
                    ->get(['id','modelsId','serviceNo','distance','timePeriod','serviceType']); // return only needed fields

        $data = $services->map(function($s){
            try {
                $enc = Crypt::encryptString((string)$s->id);
            } catch (\Exception $e) {
                $enc = (string)$s->id;
            }
            return [
                'id' => $s->id,
                'encId' => $enc,
                'modelsId' => $s->modelsId,
                'serviceNo' => $s->serviceNo,
                'distance' => $s->distance,
                'timePeriod' => $s->timePeriod,
                'serviceType' => $s->serviceType,
            ];
        });

        return response()->json(['data' => $data]);
    }

}