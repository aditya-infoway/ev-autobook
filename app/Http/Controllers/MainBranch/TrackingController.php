<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TrackingController extends Controller
{
    public function index()
    {
        return view('mainbranch.tracking');
    }

    // Search by Quotation No / Customer / Mobile / Booking No / Invoice No / Chassis No
    public function search(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $q = trim($request->input('q', ''));
        if (mb_strlen($q) < 2) return response()->json(['data' => []]);

        $rows = DB::table('lead as l')
            ->leftJoin('booking as b', function ($j) {
                $j->on('b.leadId', '=', 'l.id')->where('b.delete', 0);
            })
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->where('l.companyId', $companyId)
            ->where('l.branchId', 0)
            ->where('l.delete', 0)
            ->where(function ($w) use ($q) {
                $w->where('l.quotationNo', 'like', "%{$q}%")
                  ->orWhere('l.fixQuotationNo', 'like', "%{$q}%")
                  ->orWhere('l.leadNo', 'like', "%{$q}%")
                  ->orWhere('l.customerName', 'like', "%{$q}%")
                  ->orWhere('l.mobileNo', 'like', "%{$q}%")
                  ->orWhere('ua.accountName', 'like', "%{$q}%")
                  ->orWhere('ua.mobileNo', 'like', "%{$q}%")
                  ->orWhere('b.bookingNo', 'like', "%{$q}%")
                  ->orWhere('b.invoiceNo', 'like', "%{$q}%")
                  ->orWhere('pd.chassisNo', 'like', "%{$q}%");
            })
            ->select([
                'l.id', 'l.leadNo', 'l.quotationNo', 'l.leadStatus',
                DB::raw('COALESCE(ua.accountName, l.customerName) as customerName'),
                DB::raw('COALESCE(ua.mobileNo, l.mobileNo) as mobileNo'),
                'b.bookingNo', 'b.invoiceNo', 'pd.chassisNo',
            ])
            ->orderByDesc('l.id')
            ->limit(20)
            ->get()
            ->map(function ($r) {
                try {
                    $r->encrypted_id = Crypt::encryptString((string) $r->id);
                } catch (\Exception $e) {
                    $r->encrypted_id = (string) $r->id;
                }
                return $r;
            });

        return response()->json(['data' => $rows]);
    }

    public function show($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $lead = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->where('l.id', $id)
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->select(
                'l.*', 'm.modelName', 'v.variantName', 'c.colourName',
                DB::raw('COALESCE(ua.accountName, l.customerName) as customerName'),
                DB::raw('COALESCE(ua.mobileNo, l.mobileNo) as customerMobile')
            )
            ->first();

        if (!$lead) return response()->json(['error' => 'Not found'], 404);

        $booking = DB::table('booking as b')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->where('b.leadId', $id)
            ->where('b.companyId', $companyId)
            ->where('b.delete', 0)
            ->select('b.*', 'pd.chassisNo', 'pd.motorNo', 'pd.batteryNo')
            ->first();

        // ---------- PAYMENTS ----------
        $pay = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('managePayment', 'Lead')
            ->where('leadId', $id);

        $received = (float) (clone $pay)->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])->sum('amount');
        $refunded = (float) (clone $pay)->whereIn('voucherType', ['CASH PAYMENT', 'BANK PAYMENT'])->sum('amount');
        $refundPending = $received - $refunded;

        $historyCount = DB::table('leadhistory')
            ->where('leadId', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        $isLost      = $lead->leadStatus === 'Lost';
        $hasBooking  = (bool) $booking;
        $hasInvoice  = $hasBooking && !empty($booking->invoiceNo);
        $isDelivered = $hasBooking && (int) $booking->isBooking === 1;
        $hasChassis  = $hasBooking && (int) $booking->purchasedetailsId > 0;
        $rs          = $hasBooking ? (int) $booking->requestStatus : 0;

        // ---------- STAGES (always all 9 steps) ----------
        // status: done | pending | rejected | na
        $stages = [];
        $add = function ($key, $title, $status, $detail = '') use (&$stages) {
            $stages[] = compact('key', 'title', 'status', 'detail');
        };

        $add('lead', 'Lead', 'done', "Lead No: {$lead->leadNo}");

        $add(
            'quotation', 'Quotation',
            $lead->createQuotation == 1 ? 'done' : 'pending',
            $lead->createQuotation == 1
                ? "Q.No: {$lead->quotationNo}" . ($historyCount ? " (Revisions: {$historyCount})" : '')
                : 'Quotation not created yet'
        );

        $add(
            'booking', 'Booking',
            $hasBooking ? 'done' : 'pending',
            $hasBooking ? "Booking No: {$booking->bookingNo}" : 'Booking not created yet'
        );

        $add(
            'payment', 'Advance Payment',
            $received > 0 ? 'done' : 'pending',
            $received > 0 ? 'Received: ₹' . number_format($received, 2) : 'No payment received'
        );

        $add(
            'chassis', 'Chassis Allot',
            $hasChassis ? 'done' : 'pending',
            $hasChassis ? "Chassis: {$booking->chassisNo}" : ($hasBooking ? 'Chassis not selected' : 'Will be allotted after booking')
        );

        if ($rs === 1 && $hasChassis) {
            $add('approval', 'Chassis Approval', 'done', 'Approved');
        } elseif ($rs === 2) {
            $add('approval', 'Chassis Approval', 'rejected', 'Rejected - allot a new chassis');
        } else {
            $add('approval', 'Chassis Approval', 'pending',
                $hasChassis ? 'Approval pending' : 'Allot chassis first');
        }

        $add(
            'delivery', 'Vehicle Delivery',
            $isDelivered ? 'done' : 'pending',
            $isDelivered ? 'Vehicle delivered' : 'Delivery pending'
        );

        // Finance / Broker (only when applicable)
        $financeApplicable = $lead->paymentType === 'FINANCE' || $lead->changeVehicle == 1;
        if (!$financeApplicable) {
            $add('finance', 'Finance / Broker', 'na', 'Finance / Exchange not applicable for this order');
        } else {
            $pendingBits = [];
            if ($lead->paymentType === 'FINANCE' && (int) $lead->financeStatus === 0) $pendingBits[] = 'Finance';
            if ($lead->changeVehicle == 1 && (int) $lead->brokerStatus === 0) $pendingBits[] = 'Broker (Exchange)';
            $add(
                'finance', 'Finance / Broker',
                $pendingBits ? 'pending' : 'done',
                $pendingBits ? implode(' + ', $pendingBits) . ' pending' : 'Complete'
            );
        }

        $add(
            'invoice', 'Sales Invoice',
            $hasInvoice ? 'done' : 'pending',
            $hasInvoice ? "Invoice No: {$booking->invoiceNo}" : 'Invoice pending'
        );

        // current stage = first step that is not done
        $current = null;
        foreach ($stages as $s) {
            if (in_array($s['status'], ['pending', 'rejected'])) {
                $current = $s['key'];
                break;
            }
        }

        // progress (N/A steps are not counted)
        $applicable = array_filter($stages, fn($s) => $s['status'] !== 'na');
        $doneCount  = count(array_filter($applicable, fn($s) => $s['status'] === 'done'));
        $totalCount = count($applicable);
        $progress = [
            'done'    => $doneCount,
            'pending' => $totalCount - $doneCount,
            'total'   => $totalCount,
            'percent' => $totalCount ? (int) round($doneCount * 100 / $totalCount) : 0,
        ];

        $nextMap = [
            'quotation' => 'Create the quotation for this lead.',
            'booking'   => 'Create a booking from the quotation.',
            'payment'   => 'Collect advance payment from the customer.',
            'chassis'   => 'Allot a chassis for the booking.',
            'approval'  => $rs === 2 ? 'Chassis was rejected, allot a new chassis.' : 'Get the chassis request approved.',
            'delivery'  => 'Complete Vehicle Delivery in Chassis Allocation.',
            'finance'   => 'Complete the Finance / Broker status.',
            'invoice'   => 'Create the Sales Invoice.',
        ];
        $nextAction = (!$isLost && $current) ? ($nextMap[$current] ?? null) : null;

        // ---------- CANCEL FLOW (reverse order) ----------
        // status: done | todo | waiting
        $cancelSteps = [];
        $firstTodoSet = false;
        $step = function ($no, $key, $title, $desc, $needed, $doneText) use (&$cancelSteps, &$firstTodoSet) {
            if (!$needed) {
                $status = 'done';
            } else {
                $status = $firstTodoSet ? 'waiting' : 'todo';
                $firstTodoSet = true;
            }
            $cancelSteps[] = compact('no', 'key', 'title', 'desc', 'status', 'doneText');
        };

        // Cancel is not allowed once the invoice is created
        $cancelBlocked = $hasInvoice && !$isLost;

        if (!$cancelBlocked) {
            $step(
                1, 'delivery', 'Delete Vehicle Delivery',
                'Delivery will be cancelled and accessories will be returned.',
                $isDelivered && !$isLost,
                $isLost ? 'Already done' : 'No delivery done - skipped'
            );

            if ($hasBooking) {
                $step(
                    2, 'booking', 'Cancel Booking',
                    'Chassis will be freed and the Lead will be marked "Lost".',
                    !$isLost,
                    'Booking already cancelled'
                );
            } else {
                $step(
                    2, 'lead', 'Cancel Lead',
                    'No booking exists, so the Lead will be marked "Lost" directly.',
                    !$isLost,
                    'Lead already cancelled'
                );
            }

            $step(
                3, 'refund', 'Refund to Customer (₹' . number_format(max($refundPending, 0), 2) . ')',
                'Make a CASH / BANK PAYMENT entry from the Booking Refund page.',
                $refundPending != 0,
                'No refund pending'
            );
        }

        $cancelDone = !$cancelBlocked
            && count($cancelSteps) > 0
            && count(array_filter($cancelSteps, fn($c) => $c['status'] !== 'done')) === 0
            && $isLost;

        $warnings = [];
        if ($cancelBlocked) {
            $warnings[] = 'Sales Invoice (' . $booking->invoiceNo . ') has already been created, so this booking cannot be cancelled.';
        } elseif ($received > 0 && !$isLost) {
            $warnings[] = 'Customer has paid ₹' . number_format($received, 2) . '. A refund will be required after cancelling.';
        }

        return response()->json([
            'encId' => $encId,
            'lead' => [
                'id'           => $lead->id,
                'quotationNo'  => $lead->quotationNo,
                'leadNo'       => $lead->leadNo,
                'customerName' => $lead->customerName,
                'mobileNo'     => $lead->customerMobile,
                'model'        => trim("{$lead->modelName} {$lead->variantName} {$lead->colourName}"),
                'leadStatus'   => $lead->leadStatus,
                'paymentType'  => $lead->paymentType,
            ],
            'booking' => $booking ? [
                'id'        => $booking->id,
                'bookingNo' => $booking->bookingNo,
                'chassisNo' => $booking->chassisNo ?? null,
                'invoiceNo' => $booking->invoiceNo ?? null,
            ] : null,
            'isLost'        => $isLost,
            'current'       => $isLost ? 'cancelled' : $current,
            'nextAction'    => $nextAction,
            'progress'      => $progress,
            'received'      => $received,
            'refunded'      => $refunded,
            'refundPending' => $refundPending,
            'stages'        => $stages,
            'cancelSteps'   => $cancelSteps,
            'cancelBlocked' => $cancelBlocked,
            'cancelDone'    => $cancelDone,
            'warnings'      => $warnings,
        ]);
    }
}