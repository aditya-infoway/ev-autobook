<?php


namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Financescheme;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class LeadController extends Controller
{

    public function index()
    {
        return view('finance.pending_finance_lead',);
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $financeId = Session::get('financeId');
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
                'l.financeStatus',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'b.bookingNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.financeId', $financeId)
            ->where('l.delete', 0)
            ->where('b.delete', 0);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('l.quotationNo', 'like', "%{$search}%")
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
                'bookingNo' => $r->bookingNo,
                'bookingDate' => $r->bookingDate,
                'financeStatus' => $r->financeStatus,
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
            ->leftJoin('state as st', 'ua.stateId', '=', 'st.id')
            ->leftJoin('useraccount as f', 'l.financeLedgerId', '=', 'f.id')
            ->leftJoin('financescheme as fs', 'l.financeschemeId', '=', 'fs.id')
            ->select([
                'l.*',
                'ua.accountName',
                'ua.mobileNo',
                'ua.address1',
                'ua.address2',
                'ua.pincode',
                'ua.email',
                'ua.contactPersonName',
                'ua.bankAccountNumber',
                'ua.bankName',
                'ua.ifscCode',
                'ua.branchName',
                'ua.GSTNo',
                'ua.panNo',
                'ua.aadharCardNo',
                'ua.panImage',
                'ua.aadharImage',
                'ua.lightBillImage',
                'ua.otherDocument',
                'st.stateName',
                'ct.cityName',
                'f.accountName as  financeLedgerName',
                'fs.schemeName',
            ])
            ->where('l.companyId', $companyId)
            ->where('l.id', $id)
            ->first();

        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $bookingData = Booking::where('leadId', $id)
                    ->where('delete', 0)
                    ->first();

        $financeschemeList = Financescheme::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('schemeName')
            ->get();

        return view('finance.pending_finance_lead_details',compact('leadData', 'bookingData', 'financeschemeList'));
    }

    public function store(Request $request)
    {
        $leadId = $request->leadId;
        $companyId = Session::get('company_id');
        $leadData = Lead::where('id', $leadId)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $booking = Booking::where('leadId', $leadId)->where('delete', false)->first();
        if (!$booking) return response()->json(['error' => 'Not found'], 404);

        // Build update array
        $updateData = [
            'finalFinanceschemeId'   => $request->finalFinanceschemeId ?: 0,
            'finalLoanROI'           => $request->finalLoanROI ?: 0,
            'finalMarginMoney'       => $request->finalMarginMoney ?: 0,
            'finalFinanceAmount'     => $request->finalFinanceAmount ?: 0,
            'finalEmiAmount'         => $request->finalEmiAmount ?: 0,
            'finalTenureInMonth'     => $request->finalTenureInMonth ?: 0,
            'finalProcessingCharge'  => $request->finalProcessingCharge ?: 0,
            'finalStampDuty'         => $request->finalStampDuty ?: 0,
            'finalDoCharge'          => $request->finalDoCharge ?: 0,
            'finalOtherCharge'       => $request->finalOtherCharge ?: 0,
        ];

        // Update doLetter only if a new file is uploaded
        if ($request->hasFile('doLetter')) {
            $file = $request->file('doLetter');
            $filename = time() . '_do_letter_' . $file->getClientOriginalName();
            $file->move(public_path('upload/finance'), $filename);

            $updateData['doLetter'] = 'upload/finance/' . $filename;
        }

        $booking->update($updateData);

         $leadData->update([
            'financeStatus' => $request->financeStatus ?: 0,
        ]);

        return response()->json(['success' => 'Finance Details updated successfully.']);
    }

}