<?php

namespace App\Http\Controllers\Employee\Accountant;

use App\Http\Controllers\Controller;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class BookingController extends Controller
{

    public function chassisAllocation()
    {
        return view('employee.accountant.vehicle_delivery');
    }

    public function chassisAllocationGetData(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('branch as brn', 'b.vehicleDeliveryBranchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'b.vehicleDeliveryCreatedBy')
                    ->where('b.vehicleDeliveryCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                $join->on('br.id', '=', 'b.vehicleDeliveryCreatedBy')
                    ->whereIn('b.vehicleDeliveryCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'b.vehicleDeliveryCreatedBy')
                    ->whereNotIn('b.vehicleDeliveryCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id',
                'b.id as bookingId',
                'l.leadStatus',
                'l.quotationNo',
                'l.totalAmount',
                'l.paymentType',
                'l.dmsEnquiryNo',
                'l.brokerStatus',
                'l.financeStatus',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'b.bookingNo',
                'b.invoiceNo',
                'b.requestStatus',
                'b.vehicleDeliveryCreatedType',
                'b.nomineeName',
                'b.relationNominee',
                'b.requiredChoiceNo',
                'b.suggestNo',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('b.delete', 0)
            ->where('b.isBooking', 1);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('b.bookingNo', 'like', "%{$search}%")
                ->orWhere('b.bookingDate', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('pd.motorNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'ua.accountName', 5=>'ua.mobileNo'];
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
                'bookingId' => $r->bookingId,
                'encrypted_id' => $enc,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'leadStatus' => $r->leadStatus,
                'quotationNo' => $r->quotationNo,
                'bookingNo' => $r->bookingNo,
                'invoiceNo' => $r->invoiceNo,
                'requestStatus' => $r->requestStatus,
                'bookingDate' => $r->bookingDate,
                'chassisNo' => $r->chassisNo,
                'batteryNo' => $r->batteryNo,
                'motorNo' => $r->motorNo,
                'brokerStatus' => $r->brokerStatus,
                'financeStatus' => $r->financeStatus,
                'nomineeName' => $r->nomineeName,
                'nomineeDateOfBirth' => $r->nomineeDateOfBirth,
                'relationNominee' => $r->relationNominee,
                'requiredChoiceNo' => $r->requiredChoiceNo,
                'suggestNo' => $r->suggestNo,
                'branchName' => $r->branchName,
                'vehicleDeliveryCreatedType' => $r->vehicleDeliveryCreatedType,
                'createdByName' => $r->createdByName,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function vehicleDeliveryView($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId = Session::get('company_id');

        // ===== Lead + related master data =====
        $lead = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('useraccount as fac', 'l.financeLedgerId', '=', 'fac.id')
            ->leftJoin('finance as f', 'l.financeId', '=', 'f.id')
            ->leftJoin('financescheme as fs', 'l.financeschemeId', '=', 'fs.id')
            ->leftJoin('broker as brk', 'l.brokerId', '=', 'brk.id')
            ->where('l.id', $id)
            ->where('l.companyId', $companyId)
            ->select(
                'l.*',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ua.panNo',
                'ua.aadharCardNo',
                'ua.panImage',
                'ua.aadharImage',
                'ct.cityName',
                'fac.accountName as financeName',
                'f.salesExecutiveName',
                'fs.schemeName',
                'brk.brokerName'
            )
            ->first();

        if (!$lead) {
            abort(404);
        }

        // ===== Booking + purchase details =====
        $booking = DB::table('booking as b')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->where('b.leadId', $id)
            ->where('b.companyId', $companyId)
            ->where('b.delete', 0)
            ->select(
                'b.*',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.keyNo',
                'pd.motorNo',
                'pd.chargerNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDateFormatted"),
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirthFormatted")
            )
            ->first();

        $receivedPayment = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('managePayment', 'Lead')
            ->where('leadId', $id)
            ->sum('amount');

        return view('employee.accountant.vehicle_delivery_view', compact('lead', 'booking', 'receivedPayment'));
    }

}