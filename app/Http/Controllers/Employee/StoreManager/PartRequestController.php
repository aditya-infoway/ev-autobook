<?php

namespace App\Http\Controllers\Employee\StoreManager;

use App\Http\Controllers\Controller;
use App\Models\Jobcard;
use App\Models\Jobcardpartrequest;
use App\Models\Jobcardpartrequestitem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PartRequestController extends Controller
{
    public function accessoriesAllot()
    {
        return view('employee.storemanager.accessories_allot');
    }

    public function accessoriesAllotData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // QUERY
        $baseQuery = DB::table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('accessoriesallot as ass', function ($join) {
                $join->on('ass.leadId', '=', 'l.id')
                    ->where('ass.delete', 0);
            })
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->where('b.isBooking', 1)
            // ->where('b.accessoriesAllotStatus', 0)
            ->whereNotNull('b.id')
            ->select([
                'l.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'l.quotationNo',
                'pd.chassisNo',
                DB::raw('COUNT(ass.id) as totalAccessories'),
                DB::raw('SUM(CASE WHEN ass.allotedStatus = 1 THEN 1 ELSE 0 END) as allotedAccessories'),
                DB::raw("'Pending' as status"),
            ])
            ->groupBy(
                'l.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'l.quotationNo',
                'pd.chassisNo',
                'b.accessoriesAllotStatus',
            )
            ->havingRaw('COUNT(ass.id) > 0');

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedId = Crypt::encryptString((string)$row->id);
        }

        $recordsTotal = DB::table('lead')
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
}