<?php

namespace App\Http\Controllers;

use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReusableController extends Controller
{
    /* ===============================
       DYNAMI REPORT DATA
    =============================== */
    public function dynamicReportData($request, $companyId)
    {

        $colourId  = $request->colourId;
        return DB::table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin('city', 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->where('lead.colourId', $colourId)
            ->select([
                'lead.quotationNo',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'city.cityName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                DB::raw("'SUNIL NAIK' as salesExecutiveName"),
                DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(lead.followUpDate, '%d-%m-%Y') as followUpDate"),
                DB::raw("DATEDIFF(CURDATE(), lead.date) AS dayCount"),
                'enquirysource.source',
                'profession.professionName',

                // ⭐ Conditional Status Logic
                DB::raw("
                    CASE 
                        WHEN lead.leadStatus IN ('Hot', 'Warm', 'Cold', 'Booked') 
                        THEN 'Pending'
                        ELSE lead.leadStatus
                    END as status
                "),

                'lead.leadStatus'
            ])
            ->get()
            ->map(fn($row) => (array)$row)
            ->toArray();
    }

    public function leadReportData($request, $companyId)
    {

        return DB::table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin('city', 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin('enquirytype', 'enquirytype.id', '=', 'lead.enquirytypeId')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            ->leftJoin('employee as em', 'lead.salesexecutiveId', '=', 'em.id')
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS receivedAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    GROUP BY leadId
                ) AS p
            "), 'p.leadId', '=', 'lead.id')
            ->leftJoin(DB::raw("
                (
                    SELECT p1.leadId, p1.mode
                    FROM payment p1
                    INNER JOIN (
                        SELECT leadId, MAX(id) AS max_id
                        FROM payment
                        GROUP BY leadId
                    ) p2 ON p1.id = p2.max_id
                ) AS last_payment
            "), 'last_payment.leadId', '=', 'lead.id')
            ->leftJoin(DB::raw("
                (SELECT leadId, COUNT(*) AS historyCount
                FROM leadhistory
                WHERE `delete` = 0
                GROUP BY leadId) AS hcount
            "), 'hcount.leadId', '=', 'lead.id')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->select([
                'lead.quotationNo',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'city.cityName',
                'em.name as salesexecutiveName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(lead.expectedDeliveryDate, '%d-%m-%Y') as expectedDeliveryDate"),
                DB::raw("DATE_FORMAT(lead.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                'lead.paymentType',
                'profession.professionName',
                'enquirytype.type',
                'enquirysource.source',
                DB::raw("DATE_FORMAT(lead.bookingDate, '%d-%m-%Y') as bookingDate"),
                'lead.customerRating',
                DB::raw("DATE_FORMAT(lead.followUpDate, '%d-%m-%Y') as followUpDate"),
                'lead.enquiryStatus',
                // Base Amount (invoiceAmount if exists else totalAmount)
                DB::raw("COALESCE(booking.invoiceAmount, lead.totalAmount) AS baseAmount"),
                DB::raw("IFNULL(p.receivedAmount, 0) AS receivedAmount"),
                'last_payment.mode as lastPaymentMode',
                // Pending Calculation
                DB::raw("
                    (COALESCE(booking.invoiceAmount, lead.totalAmount) 
                    - IFNULL(p.receivedAmount, 0)) AS pendingAmount
                "),
                'purchasedetails.chassisNo',
                'lead.leadStatus',
                DB::raw("IFNULL(hcount.historyCount, 0) AS historyCount"),
                DB::raw("DATE_FORMAT(lead.created, '%d-%m-%Y') as created"),
                DB::raw("DATE_FORMAT(lead.created, '%h:%i %p') as createdTime")

            ])
            ->get()
            ->map(fn($row) => (array)$row)
            ->toArray();
    }

    public function purchaseDetailsReportData($request, $companyId)
    {
        $purchaseId = $request->purchaseId;

        return PurchaseDetail::with([
                'vehicleitem',
                'vehicleitem.ModelItem',
                'vehicleitem.variant',
                'vehicleitem.colour'
            ])
            ->where('purchaseId', $purchaseId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->get()
            ->map(function ($d) {

                return [
                    'itemName'      => $d->vehicleitem->itemName ?? '',
                    'HSNCode'       => $d->vehicleitem->HSNCode ?? '',
                    'modelName'     => $d->vehicleitem->ModelItem->modelName 
                                        ?? $d->modelName ?? '',
                    'variantName'   => $d->vehicleitem->variant->variantName 
                                        ?? $d->variantName ?? '',
                    'colourName'    => $d->vehicleitem->colour->colourName 
                                        ?? $d->colourName ?? '',
                    'chassisNo'     => $d->chassisNo,
                    'engineNo'      => $d->engineNo,
                    'quantity'      => $d->quantity,
                    'purchasePrice' => $d->purchesePrice,
                    'gstPercent'    => $d->gstPercent,
                    'netAmount'     => $d->netAmount,
                    'muNo'     => $d->muNo,
                    'keyNo'     => $d->keyNo,
                    'batteryMake'     => $d->batteryMake,
                    'batteryNo'     => $d->batteryNo,
                    'fr'     => $d->fr,
                    'pr'     => $d->pr,
                    'mfgDate' => $d->mfgDate 
                        ? Carbon::parse($d->mfgDate)->format('d-m-Y') 
                        : '',
                    'grnNumber'     => $d->grnNumber,
                    'grnDate' => $d->grnDate 
                        ? Carbon::parse($d->grnDate)->format('d-m-Y') 
                        : '',
                    'grnRecordDate' => $d->grnRecordDate 
                        ? Carbon::parse($d->grnRecordDate)->format('d-m-Y') 
                        : '',
                    'inWardStatus'  => ($d->inWardStatus == 0) ? 'Pending' : 'Complete',
                ];
            })
            ->toArray();
    }

    /* ===============================
       LEDGER DATA
    =============================== */
    public function ledgerData($request, $companyId)
    {

        return DB::table('useraccount as ua')
            ->leftJoin('state as s', 's.id', '=', 'ua.stateId')
            ->leftJoin('city as c', 'c.id', '=', 'ua.cityId')
            ->leftJoin('group as g', 'g.id', '=', 'ua.groupId')
            ->where('ua.companyId', $companyId)
            ->where('ua.delete', 0)
            ->select(
                'ua.accountName',
                'g.groupName',
                'c.cityName',
                's.stateName',
                'ua.address1',
                'ua.address2',
                'ua.phoneNo',
                'ua.mobileNo',
                DB::raw("
                    CONCAT(
                        ua.currentBalance,
                        ' ',
                        ua.currentDrOrCr
                    ) AS closingBalance
                ")
            )
            ->get()
            ->map(fn($row) => (array)$row)
            ->toArray();
    }

    public function getLedgerInfo($useraccountId)
    {

        return DB::table('useraccount as ua')
            ->leftJoin('group as g', 'g.id', '=', 'ua.groupId')
            ->where('ua.id', $useraccountId)
            ->where('ua.delete', 0)
            ->select(
                'ua.id',
                'ua.accountName',
                'ua.address1',
                'ua.address2',
                'g.groupName',
                'ua.currentBalance',
            )
            ->first();
    }

    public function getPurchase($purchaseId)
    {

        return DB::table('purchase as p')
            ->leftJoin("useraccount as ua", 'ua.id', '=', 'p.useraccountId')
            ->where('p.id', $purchaseId)
            ->where('p.delete', 0)
            ->select(
                'p.id',
                'ua.accountName',
                'p.date',
                'p.billNo',
                'p.purchaseBillNo',
            )
            ->first();
    }
}
