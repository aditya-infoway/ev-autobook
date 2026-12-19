<?php

namespace App\Http\Controllers\Employee\Accountant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class SalesRegisterController extends Controller
{
    public function index()
    {
        return view('employee.accountant.sales_register_all');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 15);
        $search = trim($request->input('search.value', ''));

        // -1 = "All" in DataTables length menu
        if ($length < 1) {
            $length = 1000000;
        }

        /* ----------------------------------------------------
         * 1) VEHICLE SALES (booking invoice)
         * ---------------------------------------------------- */
        $vehicle = DB::table('booking as b')
            ->join('lead as l', 'l.id', '=', 'b.leadId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->where('b.companyId', $companyId)
            ->where('b.delete', 0)
            ->where('l.delete', 0)
            ->whereNotNull('b.invoiceNo')
            ->where('b.invoiceNo', '!=', '')
            ->selectRaw("
                l.id                                   AS id,
                'Vehicle Sales'                        AS source,
                1                                      AS sourceRank,
                b.invoiceCompanyYearId                 AS companyyearId,
                CAST(SUBSTRING_INDEX(b.invoiceNo, '/', -1) AS UNSIGNED) AS billSeq,
                b.invoiceDate                          AS entryDate,
                b.invoiceDate                          AS invoiceDate,
                l.paymentType                          AS terms,
                ua.accountName                         AS accountName,
                b.invoiceNo                            AS invoiceNo,
                1                                      AS qtyTotal,
                b.invoiceAmount                        AS totalValue,
                0                                      AS freightInsuranceOther,
                0                                      AS cgstAmount,
                0                                      AS sgstAmount,
                0                                      AS igstAmount,
                b.invoiceAmount                        AS groundTotal
            ");

        /* ----------------------------------------------------
         * 2) DIRECT SALES
         * ---------------------------------------------------- */
        $direct = DB::table('directsales as ds')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'ds.useraccountId')
            ->where('ds.companyId', $companyId)
            ->where('ds.delete', 0)
            ->selectRaw("
                ds.id                                  AS id,
                'Direct Sales'                         AS source,
                2                                      AS sourceRank,
                ds.companyyearId                       AS companyyearId,
                CAST(SUBSTRING_INDEX(ds.billNo, '/', -1) AS UNSIGNED) AS billSeq,
                ds.date                                AS entryDate,
                ds.invoiceDate                         AS invoiceDate,
                ds.terms                               AS terms,
                ua.accountName                         AS accountName,
                ds.billNo                              AS invoiceNo,
                (SELECT COALESCE(SUM(d.quantity), 0)
                   FROM directsalesdetails d
                  WHERE d.directsalesId = ds.id AND d.`delete` = 0)  AS qtyTotal,
                ds.totalValue                          AS totalValue,
                ds.freightInsuranceOther               AS freightInsuranceOther,
                ds.cgstAmount                          AS cgstAmount,
                ds.sgstAmount                          AS sgstAmount,
                ds.igstAmount                          AS igstAmount,
                ds.groundTotal                         AS groundTotal
            ");

        /* ----------------------------------------------------
         * 3) SPARE PART SALES
         * ---------------------------------------------------- */
        $spare = DB::table('sparepartsales as sps')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'sps.useraccountId')
            ->where('sps.companyId', $companyId)
            ->where('sps.delete', 0)
            ->selectRaw("
                sps.id                                 AS id,
                'Spare Part Sales'                     AS source,
                3                                      AS sourceRank,
                sps.companyyearId                      AS companyyearId,
                CAST(SUBSTRING_INDEX(sps.invoiceNo, '/', -1) AS UNSIGNED) AS billSeq,
                sps.date                               AS entryDate,
                sps.date                               AS invoiceDate,
                sps.terms                              AS terms,
                ua.accountName                         AS accountName,
                sps.invoiceNo                          AS invoiceNo,
                (SELECT COALESCE(SUM(d.quantity), 0)
                   FROM sparepartsalesdetails d
                  WHERE d.sparepartsalesId = sps.id AND d.`delete` = 0) AS qtyTotal,
                sps.totalValue                         AS totalValue,
                sps.freightInsuranceOther              AS freightInsuranceOther,
                sps.cgstAmount                         AS cgstAmount,
                sps.sgstAmount                         AS sgstAmount,
                sps.igstAmount                         AS igstAmount,
                sps.groundTotal                        AS groundTotal
            ");

        $union = $vehicle->unionAll($direct)->unionAll($spare);

        /* ----------------------------------------------------
         * 4) TOTAL COUNT
         * ---------------------------------------------------- */
        $recordsTotal = DB::query()->fromSub($union, 'r')->count();

        /* ----------------------------------------------------
         * 5) OUTER QUERY (search + order + paging)
         * ---------------------------------------------------- */
        $outer = DB::query()->fromSub($union, 'r')->select('r.*');

        if ($search !== '') {
            $outer->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->where('r.source', 'like', $like)
                    ->orWhere('r.accountName', 'like', $like)
                    ->orWhere('r.terms', 'like', $like)
                    ->orWhere('r.invoiceNo', 'like', $like)
                    ->orWhere('r.totalValue', 'like', $like)
                    ->orWhere('r.freightInsuranceOther', 'like', $like)
                    ->orWhere('r.cgstAmount', 'like', $like)
                    ->orWhere('r.sgstAmount', 'like', $like)
                    ->orWhere('r.igstAmount', 'like', $like)
                    ->orWhere('r.groundTotal', 'like', $like);
            });
        }

        $recordsFiltered = (clone $outer)->count();

        // Ordering (default: invoiceNo ASC -> 001, 002, 003 ...)
        $columnsMap = [
            2  => 'r.entryDate',
            3  => 'r.invoiceDate',
            4  => 'r.source',
            5  => 'r.terms',
            6  => 'r.accountName',
            7  => 'r.invoiceNo',
            8  => 'r.qtyTotal',
            9  => 'r.totalValue',
            10 => 'r.freightInsuranceOther',
            11 => 'r.cgstAmount',
            12 => 'r.sgstAmount',
            13 => 'r.igstAmount',
            14 => 'r.groundTotal',
        ];

        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';
        $orderBy    = $columnsMap[$orderIndex] ?? 'r.invoiceNo';

        // Invoice No. order = Financial Year -> invoice ka last number (001, 002...) -> Vehicle, Direct, Spare Part
        if ($orderBy === 'r.invoiceNo') {
            $outer->orderBy('r.companyyearId', $orderDir)
                ->orderBy('r.billSeq', $orderDir)
                ->orderBy('r.sourceRank', $orderDir);
        } else {
            $outer->orderBy($orderBy, $orderDir)
                ->orderBy('r.companyyearId', 'asc')
                ->orderBy('r.billSeq', 'asc')
                ->orderBy('r.sourceRank', 'asc');
        }

        $rows = $outer
            ->orderBy('r.id', 'asc')
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'                    => $r->id,
                'encrypted_id'          => Crypt::encryptString((string) $r->id),
                'source'                => $r->source,
                'date'                  => $r->entryDate ? date('d-m-Y', strtotime($r->entryDate)) : '',
                'invoiceDate'           => $r->invoiceDate ? date('d-m-Y', strtotime($r->invoiceDate)) : '',
                'terms'                 => $r->terms,
                'accountName'           => $r->accountName,
                'invoiceNo'             => $r->invoiceNo,
                'qtyTotal'              => $r->qtyTotal,
                'totalValue'            => $r->totalValue,
                'freightInsuranceOther' => $r->freightInsuranceOther,
                'cgstAmount'            => $r->cgstAmount,
                'sgstAmount'            => $r->sgstAmount,
                'igstAmount'            => $r->igstAmount,
                'groundTotal'           => $r->groundTotal,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
}