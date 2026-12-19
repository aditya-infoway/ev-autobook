<?php
namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelItem;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Validator;

class ModelController extends Controller
{
    public function index()
    {
        return view('mainbranch.model');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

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

    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        $addType = Session::get('app_mode');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        ModelItem::create([
            'companyId' => $companyId,
            'addType' => $addType,
            'categoryId' => $request->categoryId,
            'modelName' => $request->modelName,
            'status' => $request->status ? 1 : 0,
            'delete' => false,
        ]);

        return response()->json(['success'=>'Model added successfully.']);
    }

    public function edit($encryptedId)
    {
        try { $id = (int) Crypt::decryptString($encryptedId); }
        catch (\Exception $e) { return response()->json(['error'=>'Invalid id'], 404); }

        $companyId = Session::get('company_id');
        $model = ModelItem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (! $model) return response()->json(['error'=>'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'modelName' => $model->modelName,
            'categoryId' => $model->categoryId,
            'status' => (int)$model->status
        ]);
    }

    public function update(Request $request, $encryptedId)
    {
        try { $id = (int) Crypt::decryptString($encryptedId); }
        catch (\Exception $e) { return response()->json(['error'=>'Invalid id'], 404); }

        $companyId = Session::get('company_id');
        $model = ModelItem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (! $model) return response()->json(['error'=>'Not found'], 404);

        $model->modelName = $request->modelName;
        $model->categoryId = $request->categoryId;
        $model->status = $request->status ? 1 : 0;
        $model->save();

        return response()->json(['success'=>'Model updated successfully.']);
    }

    public function destroy($encryptedId)
    {
        try { $id = (int) Crypt::decryptString($encryptedId); }
        catch (\Exception $e) { return response()->json(['error'=>'Invalid id'], 404); }

        $companyId = Session::get('company_id');
        $model = ModelItem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (! $model) return response()->json(['error'=>'Not found'], 404);

        // CHECK: Variant table me use ho raha hai ya nahi
        $isUsed = Variant::where('modelsId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Model is already used in variant. Cannot delete.'
            ], 400);
        }

        // Soft logical delete using `delete` boolean
        $model->delete = true;
        $model->save();

        return response()->json(['success'=>'Model deleted successfully.']);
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

    public function employeeModelsList(Request $request)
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