<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Colour;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class ColourController extends Controller
{
    public function index()
    {
        return view('branch.colour');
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
        $base = DB::table('colour as c')
            ->leftJoin('variant as v', function($join) use ($companyId) {
                $join->on('c.variantId', '=', 'v.id')
                    ->where('v.companyId', '=', $companyId);
            })
            ->leftJoin('models as m', function($join) use ($companyId) {
                $join->on('v.modelsId', '=', 'm.id')
                    ->where('m.companyId', '=', $companyId);
            })
            ->select([
                'c.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.colourPicker',
                'c.status',
                DB::raw("DATE_FORMAT(c.created, '%d-%m-%Y') as created")
            ])
            ->where('c.companyId', $companyId)
            ->where('c.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('c.colourName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'c.id', 1=>'v.variantName', 2=>'c.colourName', 3=>'c.colourPicker', 4=>'m.created', 5=>'m.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'c.id';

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
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'colourPicker' => $r->colourPicker,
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

    public function colourList(Request $request)
    {
        $companyId = Session::get('company_id');

        $variantId = $request->input('variantId', null);

        $query = DB::table('colour')
            ->select('id', 'colourName', 'variantId')
            ->where('companyId', $companyId)
            ->where('delete', false);

        if (!is_null($variantId) && $variantId !== '') {
            $query->where('variantId', $variantId);
        }

        $rows = $query->orderBy('colourName')->get();
        
        return response()->json($rows);
    }

}
