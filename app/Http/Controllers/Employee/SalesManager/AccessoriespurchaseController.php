<?php

namespace App\Http\Controllers\Employee\SalesManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class AccessoriespurchaseController extends Controller
{

    public function accessoriesStockReport()
    {
        return view('employee.salesmanager.accessories_stock_report');
    }

    public function accessoriesStockReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        $baseQuery = DB::table('models as m')
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->select([
                'm.id as modelsId',
                'm.modelName',
            ]);

        $recordsTotal = (clone $baseQuery)->count();

        if (!empty($search)) {
            $baseQuery->where('m.modelName', 'like', "%{$search}%");
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $data = $baseQuery
            ->orderBy('m.modelName', 'asc')
            ->skip($start)
            ->take($length)
            ->get();

        foreach ($data as $row) {
            $row->encryptedModelsId = Crypt::encryptString((string) $row->modelsId);
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function accessoriesStockReportDetails($encryptedId){

        try {
            $modelsId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        return view('employee.salesmanager.accessories_stock_report_details',compact('modelsId'));
    }

    public function accessoriesStockReportDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');
        $modelsId  = $request->modelsId;

        if (!$modelsId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // Step 1: variant table se us modelsId ke saare variantIds lo
        $variantIds = DB::table('variant')
            ->where('modelsId', $modelsId)
            ->pluck('id')
            ->toArray();

        if (empty($variantIds)) {
            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => []
            ]);
        }

         // MAIN QUERY
         $baseQuery = DB::table('accessoriesitem as ai')

            ->leftJoin('accessoriesipurchasedetails as apd', function ($join) {
                $join->on('apd.accessoriesitemId', '=', 'ai.id')
                    ->where('apd.inWardStatus', 1)
                    ->where('apd.currentStock', '!=', 0);
            })

            ->where('ai.companyId', $companyId)
            ->where('ai.delete', 0)

            ->where(function ($q) use ($variantIds) {

                foreach ($variantIds as $variantId) {

                    $q->orWhereRaw('FIND_IN_SET(?, ai.variantId)', [$variantId]);

                }

            })

            ->select([
                'ai.id',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.unit',
                'ai.listofGroup',
                DB::raw('COALESCE(SUM(apd.currentStock), 0) as totalStock'),
            ])

            ->groupBy(
                'ai.id',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.unit',
                'ai.listofGroup'
            )

            ->havingRaw('COALESCE(SUM(apd.currentStock), 0) > 0');

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->Where('ai.itemName', 'like', "%{$search}%")
                ->orWhere('ai.HSNCode', 'like', "%{$search}%")
                ->orWhere('ai.unit', 'like', "%{$search}%")
                ->orWhere('ai.codeNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        $recordsTotal = DB::table('accessoriesitem')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function accessoriesStockModalData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $accessoriesItemId = $request->accessoriesItemId;

        $data = DB::table('accessoriesipurchasedetails as ap')
            ->leftJoin('accessoriesitem as ai', 'ai.id', '=', 'ap.accessoriesitemId')
            ->where('ap.companyId', $companyId)
            ->where('ap.accessoriesitemId', $accessoriesItemId)
            ->where('ap.delete', 0)
            ->where('ap.inWardStatus', 1)
            ->where('ap.currentStock', '!=', 0)
            ->select([
                DB::raw("DATE_FORMAT(ap.inwardDate,'%d-%m-%Y') as inwardDate"),
                DB::raw("
                    CASE 
                        WHEN ap.accessoriesipurchaseId = 0 
                        THEN 'OP.Stock'
                        ELSE '-'
                    END as type
                "),
                'ap.id',
                'ap.gstPercent',
                'ap.purchesePrice',
                'ap.salesPrice',
                'ap.currentStock',
                'ai.calculatedSalesPrice',
            ])
            ->get();

        return response()->json([
            'data' => $data
        ]);
    }

}