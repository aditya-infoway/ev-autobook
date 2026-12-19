<?php
namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Validator;

class ModelController extends Controller
{
    public function index()
    {
        return view('branch.model');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('models as m')
            ->leftJoin('category as c', function($join) use ($companyId) {
                $join->on('m.categoryId', '=', 'c.id')
                    ->where('c.companyId', '=', $companyId);
            })
            ->select([
                'm.id',
                'm.modelName',
                'm.categoryId',
                'c.categoryName',
                'm.status',
                DB::raw("DATE_FORMAT(m.created, '%d-%m-%Y') as created")
            ])
            ->where('m.companyId', $companyId)
            ->where('m.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('c.categoryName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'m.id', 1=>'m.modelName', 2=>'c.categoryName', 3=>'m.created', 4=>'m.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'm.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function($r){
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }
            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'modelName' => $r->modelName,
                'categoryId' => $r->categoryId,
                'categoryName' => $r->categoryName ?? '',
                'status' => $r->status ? 'Active' : 'Inactive',
                'created' => $r->created,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function modelsList(Request $request)
    {
        $companyId = Session::get('company_id');

        $rows = DB::table('models')
            ->select('id', 'modelName')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->orderBy('modelName')
            ->get();

        return response()->json($rows);
    }

}