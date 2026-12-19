<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\Concerns\ExportsExcel;

class FinanceRegisterController extends Controller
{
    use ExportsExcel;

    /**
     * Common base: finance wali booked leads + finance scheme + finance ledger
     */
    private function base($companyId, $companyyearId, $start, $end)
    {
        return DB::table('lead as l')
            ->join('booking as b', function ($j) {
                $j->on('b.leadId', '=', 'l.id')->where('b.delete', 0);
            })
            ->join('financescheme as fs', 'fs.id', '=', 'l.financeschemeId')
            ->leftJoin('useraccount as fua', 'fua.id', '=', 'fs.useraccountId')
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('l.paymentType', 'FINANCE')
            ->where('l.financeschemeId', '>', 0)
            ->where('l.financeAmount', '>', 0)
            ->where('l.leadStatus', '!=', 'Lost')
            ->whereBetween('b.bookingDate', [$start, $end]);
    }

    /** Finance scheme ko company ke andar verify karke laata hai */
    private function findScheme($schemeId)
    {
        return DB::table('financescheme as fs')
            ->leftJoin('useraccount as fua', 'fua.id', '=', 'fs.useraccountId')
            ->where('fs.id', $schemeId)
            ->where('fs.companyId', Session::get('companyId'))
            ->where('fs.delete', 0)
            ->select('fs.id', 'fs.schemeName', 'fua.accountName as financeName')
            ->first();
    }

    // ================= PAGE 1 =================
    public function index()
    {
        return view('pages.finance_register');
    }

    // Page 1 : chart + analysis (finance - scheme wise)
    public function chartData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $rows = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->groupBy('fs.id', 'fs.schemeName', 'fua.accountName')
            ->select([
                DB::raw("CONCAT(COALESCE(fua.accountName,''), ' - ', fs.schemeName) as label"),
                DB::raw('COUNT(l.id) as total'),
                DB::raw('SUM(l.financeAmount) as financeAmount'),
            ])
            ->get();

        return response()->json([
            'chart' => [
                'labels' => $rows->pluck('label'),
                'values' => $rows->pluck('total'),
            ],
            'chartTable' => $rows,
            'footer' => [
                'total'         => $rows->sum('total'),
                'financeAmount' => $rows->sum('financeAmount'),
            ],
        ]);
    }

    // Page 1 : finance scheme list
    public function data(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->groupBy('fs.id', 'fs.schemeName', 'fua.accountName')
            ->select([
                'fs.id as schemeId',
                'fs.schemeName',
                'fua.accountName as financeName',
                DB::raw('COUNT(l.id) as totalEnq'),
                DB::raw('SUM(l.financeAmount) as financeAmount'),
            ]);

        $recordsTotal = DB::query()->fromSub($base, 't')->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('fs.schemeName', 'like', "%{$search}%")
                  ->orWhere('fua.accountName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = DB::query()->fromSub($base, 'x')->count();

        $data = $base->orderByDesc('totalEnq')->offset($start)->limit($length)->get();

        foreach ($data as $row) {
            $row->encryptedSchemeId = Crypt::encryptString((string) $row->schemeId);
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    // ================= PAGE 2 : scheme ke model / variant / colour =================
    public function models($encScheme)
    {
        try {
            $schemeId = (int) Crypt::decryptString($encScheme);
        } catch (\Exception $e) {
            abort(404);
        }

        $scheme = $this->findScheme($schemeId);
        if (!$scheme) abort(404);

        return view('pages.finance_register_models', [
            'encScheme' => $encScheme,
            'scheme'    => $scheme,
        ]);
    }

    public function modelsData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $schemeId = (int) Crypt::decryptString($request->encScheme);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->where('fs.id', $schemeId)
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId', 'm.modelName', 'v.variantName', 'c.colourName')
            ->select([
                'm.modelName', 'v.variantName', 'c.colourName', 'l.colourId',
                DB::raw('COUNT(l.id) as totalEnq'),
                DB::raw('SUM(l.financeAmount) as financeAmount'),
            ]);

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                  ->orWhere('v.variantName', 'like', "%{$search}%")
                  ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $total = DB::query()->fromSub($base, 'x')->count();
        $data  = DB::query()->fromSub($base, 'x')
            ->orderBy('modelName')->orderBy('variantName')->orderBy('colourName')
            ->offset($start)->limit($length)->get();

        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string) $row->colourId);
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }

    // ================= PAGE 3 : details =================
    public function details($encScheme, $encColour)
    {
        try {
            $schemeId = (int) Crypt::decryptString($encScheme);
            $colourId = (int) Crypt::decryptString($encColour);
        } catch (\Exception $e) {
            abort(404);
        }

        $scheme = $this->findScheme($schemeId);
        if (!$scheme) abort(404);

        return view('pages.finance_register_details', compact('schemeId', 'colourId', 'scheme'));
    }

    public function detailsData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $schemeId = (int) $request->schemeId;
        $colourId = (int) $request->colourId;
        if (!$schemeId || !$colourId) return response()->json(['error' => 'Invalid id'], 422);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $companyName = UserCompany::where('companyId', $companyId)->value('companyName');

        $base = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->where('fs.id', $schemeId)
            ->where('l.colourId', $colourId)
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('city as ct', 'ct.id', '=', 'ua.cityId')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('finance as f', 'f.id', '=', 'l.financeId')
            ->leftJoin('branch as brn', 'brn.id', '=', 'b.branchId')
            ->leftJoin('company as com', function ($j) {
                $j->on('com.id', '=', 'b.createdBy')->where('b.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($j) {
                $j->on('br.id', '=', 'b.createdBy')->whereIn('b.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($j) {
                $j->on('emp.id', '=', 'b.createdBy')->whereNotIn('b.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'm.modelName', 'v.variantName', 'c.colourName',
                'l.quotationNo', 'l.dmsEnquiryNo',
                'ua.accountName', 'ua.mobileNo', 'ct.cityName',
                'pd.chassisNo',
                'fua.accountName as financeName',
                'fs.schemeName',
                'f.salesExecutiveName as financeExecutive',
                'l.totalAmount', 'l.financeAmount', 'l.marginMoney', 'l.emiAmount',
                'l.tenureInMonth', 'l.loanROI',
                'l.processingCharge', 'l.stampDuty', 'l.doCharge', 'l.otherCharge',
                'b.bookingNo', 'b.invoiceNo', 'b.invoiceAmount', 'b.createdType',
                DB::raw("CASE WHEN b.financeDownPaymentReceived = 1 THEN 'Received' ELSE 'Pending' END as downPaymentStatus"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        $recordsTotal = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                  ->orWhere('b.bookingNo', 'like', "%{$search}%")
                  ->orWhere('ua.accountName', 'like', "%{$search}%")
                  ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                  ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                  ->orWhere('fs.schemeName', 'like', "%{$search}%")
                  ->orWhere('fua.accountName', 'like', "%{$search}%");
            });
        }

        // Excel export (date + search filter ke saath)
        if ((int) $request->input('export') === 1) {
            return $this->exportFinanceRegisterExcel($base);
        }

        $recordsFiltered = (clone $base)->count();
        $data = $base->orderByDesc('b.id')->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    private function exportFinanceRegisterExcel($base)
    {
        $headings = [
            'Booking No', 'Booking Date', 'Quotation No', 'DMS Enquiry No', 'DMS Enquiry Date',
            'Customer Name', 'Mobile No', 'City', 'Model', 'Variant', 'Colour', 'Chassis No',
            'Finance', 'Finance Scheme', 'Finance Executive',
            'Total Amount', 'Finance Amount', 'Margin Money', 'EMI', 'Tenure (Months)', 'Loan ROI',
            'Processing Charge', 'Stamp Duty', 'DO Charge', 'Other Charge',
            'Down Payment', 'Invoice No', 'Invoice Amount',
            'Branch', 'Created By', 'Created Type',
        ];

        $query = $base->orderByDesc('b.id');

        return $this->downloadExcel(
            $this->exportFileName('finance_register'),
            $headings,
            $query,
            function ($r) {
                return [
                    $r->bookingNo, $r->bookingDate, $r->quotationNo, $r->dmsEnquiryNo, $r->dmsEnquiryDate,
                    $r->accountName, $r->mobileNo, $r->cityName, $r->modelName, $r->variantName, $r->colourName, $r->chassisNo,
                    $r->financeName, $r->schemeName, $r->financeExecutive,
                    (float) $r->totalAmount, (float) $r->financeAmount, (float) $r->marginMoney, (float) $r->emiAmount,
                    $r->tenureInMonth, (float) $r->loanROI,
                    (float) $r->processingCharge, (float) $r->stampDuty, (float) $r->doCharge, (float) $r->otherCharge,
                    $r->downPaymentStatus, $r->invoiceNo, (float) $r->invoiceAmount,
                    $r->branchName, $r->createdByName, $r->createdType,
                ];
            }
        );
    }
}