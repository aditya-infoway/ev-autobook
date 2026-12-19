<?php

namespace App\Http\Controllers\Employee\Accountant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class PurchaseRegisterController extends Controller
{
    public function index()
    {
        return view('employee.accountant.purchase_register');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName ?? '';
        $quotedCompany = DB::getPdo()->quote($companyName);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 15);
        $search = trim($request->input('search.value', ''));

        // -1 = "All" in DataTables length menu
        if ($length < 1) {
            $length = 1000000;
        }

        /* ----------------------------------------------------
         * 1) VEHICLE PURCHASE (sub query)
         * ---------------------------------------------------- */
        $vehicle = DB::table('purchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('branch as b', 'p.branchId', '=', 'b.id')
            ->leftJoin('purchaseorder as po', 'p.purchaseorderId', '=', 'po.id')
            ->where('p.companyId', $companyId)
            ->where('p.delete', 0)
            ->selectRaw("
                p.id                            AS id,
                'Vehicle'                       AS source,
                1                               AS sourceRank,
                p.companyyearId                 AS companyyearId,
                CAST(SUBSTRING_INDEX(p.billNo, '/', -1) AS UNSIGNED) AS billSeq,
                p.date                          AS entryDate,
                p.type                          AS type,
                po.orderNo                      AS orderNo,
                p.terms                         AS terms,
                ua.accountName                  AS accountName,
                p.billNo                        AS billNo,
                p.purchaseBillNo                AS purchaseBillNo,
                p.purchaseBillDocument          AS purchaseBillDocument,
                COALESCE(NULLIF(b.branchName, ''), {$quotedCompany}) AS branchName,
                (SELECT COALESCE(SUM(d.quantity), 0)
                   FROM purchasedetails d
                  WHERE d.purchaseId = p.id AND d.`delete` = 0)      AS qtyTotal,
                p.totalValue                    AS totalValue,
                p.freightInsuranceOther         AS freightInsuranceOther,
                p.cgstAmount                    AS cgstAmount,
                p.sgstAmount                    AS sgstAmount,
                p.igstAmount                    AS igstAmount,
                p.groundTotal                   AS groundTotal,
                p.gstPortalSubmission           AS gstPortalSubmission,
                p.gstPortalSubmissionChanged    AS gstPortalSubmissionChanged,
                p.billStatus                    AS billStatus,
                CASE WHEN EXISTS (
                        SELECT 1 FROM purchasedetails d
                         WHERE d.purchaseId = p.id AND d.`delete` = 0
                           AND NOT (d.grnVerify <=> 3)
                     ) THEN 'Pending' ELSE 'Success' END             AS status,
                0                               AS inwardedCount
            ");

        /* ----------------------------------------------------
         * 2) SPARE PART PURCHASE (sub query)
         * ---------------------------------------------------- */
        $spare = DB::table('sparepartpurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('sparepartpurchaseorder as po', 'p.sparepartpurchaseorderId', '=', 'po.id')
            ->where('p.companyId', $companyId)
            ->where('p.branchId', 0)
            ->where('p.delete', 0)
            ->selectRaw("
                p.id                            AS id,
                'Spare Part'                    AS source,
                2                               AS sourceRank,
                p.companyyearId                 AS companyyearId,
                CAST(SUBSTRING_INDEX(p.billNo, '/', -1) AS UNSIGNED) AS billSeq,
                p.date                          AS entryDate,
                p.type                          AS type,
                po.orderNo                      AS orderNo,
                p.terms                         AS terms,
                ua.accountName                  AS accountName,
                p.billNo                        AS billNo,
                p.purchaseBillNo                AS purchaseBillNo,
                p.purchaseBillDocument          AS purchaseBillDocument,
                {$quotedCompany}                AS branchName,
                (SELECT COALESCE(SUM(d.quantity), 0)
                   FROM sparepartpurchasedetails d
                  WHERE d.sparepartpurchaseId = p.id AND d.`delete` = 0) AS qtyTotal,
                p.totalValue                    AS totalValue,
                p.freightInsuranceOther         AS freightInsuranceOther,
                p.cgstAmount                    AS cgstAmount,
                p.sgstAmount                    AS sgstAmount,
                p.igstAmount                    AS igstAmount,
                p.groundTotal                   AS groundTotal,
                p.gstPortalSubmission           AS gstPortalSubmission,
                p.gstPortalSubmissionChanged    AS gstPortalSubmissionChanged,
                NULL                            AS billStatus,
                CASE WHEN EXISTS (
                        SELECT 1 FROM sparepartpurchasedetails d
                         WHERE d.sparepartpurchaseId = p.id AND d.`delete` = 0
                           AND d.inWardStatus = 0
                     ) THEN 'Pending' ELSE 'Success' END             AS status,
                (SELECT COUNT(*) FROM sparepartpurchasedetails d
                  WHERE d.sparepartpurchaseId = p.id AND d.`delete` = 0
                    AND d.inWardStatus = 1)                          AS inwardedCount
            ");

        $union = $vehicle->unionAll($spare);

        /* ----------------------------------------------------
         * 3) TOTAL COUNT
         * ---------------------------------------------------- */
        $recordsTotal = DB::query()->fromSub($union, 'r')->count();

        /* ----------------------------------------------------
         * 4) OUTER QUERY (search + order + paging)
         * ---------------------------------------------------- */
        $outer = DB::query()->fromSub($union, 'r')->select('r.*');

        if ($search !== '') {
            $outer->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->where('r.source', 'like', $like)
                    ->orWhere('r.accountName', 'like', $like)
                    ->orWhere('r.orderNo', 'like', $like)
                    ->orWhere('r.type', 'like', $like)
                    ->orWhere('r.terms', 'like', $like)
                    ->orWhere('r.billNo', 'like', $like)
                    ->orWhere('r.purchaseBillNo', 'like', $like)
                    ->orWhere('r.branchName', 'like', $like)
                    ->orWhere('r.totalValue', 'like', $like)
                    ->orWhere('r.freightInsuranceOther', 'like', $like)
                    ->orWhere('r.cgstAmount', 'like', $like)
                    ->orWhere('r.sgstAmount', 'like', $like)
                    ->orWhere('r.igstAmount', 'like', $like)
                    ->orWhere('r.groundTotal', 'like', $like)
                    ->orWhere('r.status', 'like', $like);
            });
        }

        $recordsFiltered = (clone $outer)->count();

        // Ordering (default: billNo DESC)
        $columnsMap = [
            2  => 'r.entryDate',
            3  => 'r.source',
            4  => 'r.type',
            5  => 'r.orderNo',
            6  => 'r.terms',
            7  => 'r.accountName',
            8  => 'r.billNo',
            9  => 'r.purchaseBillNo',
            11 => 'r.branchName',
            12 => 'r.qtyTotal',
            13 => 'r.totalValue',
            14 => 'r.freightInsuranceOther',
            15 => 'r.cgstAmount',
            16 => 'r.sgstAmount',
            17 => 'r.igstAmount',
            18 => 'r.groundTotal',
            20 => 'r.status',
        ];

        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        $orderBy    = $columnsMap[$orderIndex] ?? 'r.billNo';

        // Bill No. order = Financial Year -> bill ka last number (001, 002...) -> Vehicle pehle, phir Spare Part
        // Example: V/001, SP/001, V/002, SP/002 ... ya Common Series me 001, 002, 003 ...
        if ($orderBy === 'r.billNo') {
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
            $isVehicle = $r->source === 'Vehicle';

            return [
                'id'                         => $r->id,
                'encrypted_id'               => Crypt::encryptString((string) $r->id),
                'source'                     => $r->source,
                'date'                       => $r->entryDate ? date('d-m-Y', strtotime($r->entryDate)) : '',
                'type'                       => $r->type,
                'orderNo'                    => $r->orderNo,
                'terms'                      => $r->terms,
                'accountName'                => $r->accountName,
                'billNo'                     => $r->billNo,
                'purchaseBillNo'             => $r->purchaseBillNo,
                'purchaseBillDocument'       => $r->purchaseBillDocument,
                'branchName'                 => $r->branchName,
                'qtyTotal'                   => $r->qtyTotal,
                'totalValue'                 => $r->totalValue,
                'freightInsuranceOther'      => $r->freightInsuranceOther,
                'cgstAmount'                 => $r->cgstAmount,
                'sgstAmount'                 => $r->sgstAmount,
                'igstAmount'                 => $r->igstAmount,
                'groundTotal'                => $r->groundTotal,
                'gstPortalSubmission'        => $r->gstPortalSubmission,
                'gstPortalSubmissionChanged' => (int) $r->gstPortalSubmissionChanged,
                'status'                     => $r->status,

                // Action button flags
                'showInward' => $isVehicle ? ($r->billStatus === 'Bill Verify') : true,
                'canEdit'    => $isVehicle ? ($r->status === 'Pending') : ((int) $r->inwardedCount === 0),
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