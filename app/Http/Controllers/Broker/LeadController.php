<?php


namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class LeadController extends Controller
{

    public function index()
    {
        return view('broker.exchange_lead',);
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $brokerId = Session::get('brokerId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('lead as l')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->select([
                'l.id',
                'l.quotationNo',
                'l.existingCustomerModel',
                'l.existingCustomerVariant',
                'l.existingVehicleYear',
                'l.brokerStatus',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'b.bookingNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.brokerId', $brokerId)
            ->where('l.delete', 0)
            ->where('b.delete', 0);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('l.existingCustomerModel', 'like', "%{$search}%")
                ->orWhere('l.existingCustomerVariant', 'like', "%{$search}%")
                ->orWhere('l.existingVehicleYear', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('b.bookingNo', 'like', "%{$search}%")
                ->orWhere('b.bookingDate', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'ua.accountName', 2=>'ua.mobileNo'];
        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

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
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'quotationNo' => $r->quotationNo,
                'existingCustomerModel' => $r->existingCustomerModel,
                'existingCustomerVariant' => $r->existingCustomerVariant,
                'existingVehicleYear' => $r->existingVehicleYear,
                'brokerStatus' => $r->brokerStatus,
                'bookingNo' => $r->bookingNo,
                'bookingDate' => $r->bookingDate,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function details($encryptedId)
    {
         try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $leadData =DB::table('lead as l')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->select([
                'l.*',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
            ])
            ->where('l.companyId', $companyId)
            ->where('l.id', $id)
            ->first();

        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        return view('broker.exchange_lead_details',compact('leadData'));
    }

    public function store(Request $request)
    {
        $leadId = $request->leadId;
        $companyId = Session::get('company_id');
        $leadData = Lead::where('id', $leadId)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        // UPDATE LEAD TABLE FROM REQUEST
        $leadData->update([
            'marketPrice' => $request->marketPrice ?: 0,
            'differenceAmount' => $request->differenceAmount ?: 0,
            'brokerStatus' => $request->brokerStatus ?: 0,
        ]);

        return response()->json(['success' => 'Exchange details updated successfully.']);
    }

}
