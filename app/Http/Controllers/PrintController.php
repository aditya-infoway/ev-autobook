<?php

namespace App\Http\Controllers;

use App\Models\Accessoriesallot;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Broker;
use App\Models\Country;
use App\Models\Financescheme;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\PurchaseDetail;
use App\Models\Useraccount;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class PrintController extends Controller
{

    public function deliveryPrint($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        $lead = DB::table('lead')
            ->leftJoin('booking', 'booking.leadID', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin('useraccount as fac', 'lead.financeLedgerId', '=', 'fac.id')
            ->leftJoin('finance as f', 'lead.financeId', '=', 'f.id')
            ->leftJoin('financescheme as fs', 'lead.financeschemeId', '=', 'fs.id')
            ->leftJoin("employee as em", 'lead.salesexecutiveId', '=', 'em.id')
            ->leftJoin("role as rl", 'em.roleId', '=', 'rl.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'lead.createdBy')
                        ->whereIn('lead.createdType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'lead.createdBy')
                    ->whereNotIn('lead.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select(
                'lead.*',
                'booking.*',
                'booking.branchId as bookingBranchId',
                'purchasedetails.chassisNo',
                'purchasedetails.batteryNo',
                'purchasedetails.keyNo',
                'purchasedetails.motorNo',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'profession.professionName',
                'enquirysource.source',
                'fac.accountName as financeName',
                'f.salesExecutiveName',
                'fs.schemeName',
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("COALESCE(com.contactNo, br.mobileNo, emp.mobileNo) as createdByMobileNo"),
                'em.name as employeeName',
                'rl.roleName',
            )
            ->where('lead.id', $id)
            ->first();

        if (!$lead) {
            abort(404, "Record not found");
        }

        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
            ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'city.cityName'
            )
            ->first();

        $branch = Branch::leftJoin("state", 'state.id', '=', 'branch.stateId')
            ->leftJoin("city", 'city.id', '=', 'branch.cityId')
            ->where('branch.companyId', $companyId)
            ->where('branch.id', $lead->bookingBranchId)
            ->select(
                'branch.*',
                'state.stateName',
                'city.cityName'
            )
            ->first();

        $useraccount = Useraccount::leftJoin("state", 'state.id', '=', 'useraccount.stateId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin("city as district", 'district.id', '=', 'useraccount.districtId')
            ->leftJoin("city as taluka", 'taluka.id', '=', 'useraccount.districtId')  // corrected
            ->where('companyId', $companyId)
            ->where('useraccount.id', $lead->useraccountId)
            ->select(
                'useraccount.*',
                'state.stateName',
                'district.cityName as districtName',
                'taluka.cityName as talukaName',
                'city.cityName'
            )
            ->first();

        $paymentList = Payment::where('leadId', $id)
            ->where('companyId', $companyId)
            ->where('managePayment', 'Lead')
            ->where('leadId', $id)
            ->whereIn('verifyStatus', ['Pending', 'Verified'])
            ->where('delete', 0)
            ->get();

        return view('pages.delivery_print', [
            'lead' => $lead,
            'userCompany' => $userCompany,
            'branch'      => $branch,
            'useraccount' => $useraccount,
            'paymentList' => $paymentList
        ]);
    }

    public function invoicePrint($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        $lead = DB::table('lead')
            ->leftJoin('booking', 'booking.leadID', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            ->leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.financeId')
            ->select(
                'lead.*',
                'booking.*',
                'purchasedetails.chassisNo',
                'purchasedetails.batteryNo',
                'purchasedetails.keyNo',
                'purchasedetails.batteryNo',
                'purchasedetails.motorNo',
                'purchasedetails.chargerNo',
                'purchasedetails.gstPercent',
                'vehicleitem.itemName',
                'vehicleitem.HSNCode',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'useraccount.accountName as financeName',
            )
            ->where('lead.id', $id)
            ->first();

        if (!$lead) {
            abort(404, "Record not found");
        }

        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
                    ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();

        $useraccount = Useraccount::leftJoin("state", 'state.id', '=', 'useraccount.stateId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin("city as district", 'district.id', '=', 'useraccount.districtId')
            ->leftJoin("city as taluka", 'taluka.id', '=', 'useraccount.districtId')  // corrected
            ->where('companyId', $companyId)
            ->where('useraccount.id', $lead->useraccountId)
            ->select(
                'useraccount.*',
                'state.stateName',
                'state.iso2',
                'district.cityName as districtName',
                'taluka.cityName as talukaName',
                'city.cityName'
            )
            ->first();

        $accessoriesallotList = Accessoriesallot::leftJoin('accessoriesitem', 'accessoriesitem.id', '=', 'accessoriesallot.accessoriesitemId')
        ->select(
                'accessoriesallot.*',
                'accessoriesitem.itemName',
                'accessoriesitem.codeNo',
                'accessoriesitem.HSNCode',
        )
        ->where('accessoriesallot.leadId', $id)
        ->get();

        return view('pages.invoice_print', [
            'lead' => $lead,
            'userCompany' => $userCompany,
            'useraccount' => $useraccount,
            'accessoriesallotList' => $accessoriesallotList,
        ]);

    }

    public function leadBookingPrint($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        $lead = DB::table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.financeId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirytype', 'enquirytype.id', '=', 'lead.enquirytypeId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin("employee as em", 'lead.salesexecutiveId', '=', 'em.id')
            ->leftJoin("role as rl", 'em.roleId', '=', 'rl.id')
            ->select(
                'lead.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'useraccount.accountName as financeName',
                'profession.professionName',
                'enquirytype.type',
                'enquirysource.source',
                'em.name as employeeName',
                'rl.roleName',
            )
            ->where('lead.id', $id)
            ->first();

        if (!$lead) {
            abort(404, "Record not found");
        }

        $voucher = DB::table('payment')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'payment.useraccountId')
            ->where('payment.leadId', $id)
            ->orderBy('payment.id', 'asc')
            ->select([
                'payment.*',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'useraccount.address1',
                'useraccount.address2',
                'useraccount.pincode',
            ])
            ->first();

        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
                    ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();

        $branch = Branch::leftJoin("state", 'state.id', '=', 'branch.stateId')
            ->leftJoin("city", 'city.id', '=', 'branch.cityId')
            ->where('branch.companyId', $companyId)
            ->where('branch.id', $lead->quotationBranchId)
            ->select(
                'branch.*',
                'state.stateName',
                'city.cityName'
            )
            ->first();

        $useraccount = Useraccount::leftJoin("state", 'state.id', '=', 'useraccount.stateId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin("city as district", 'district.id', '=', 'useraccount.districtId')
            ->leftJoin("city as taluka", 'taluka.id', '=', 'useraccount.talukaId')  // corrected
            ->where('companyId', $companyId)
            ->where('useraccount.id', $lead->useraccountId)
            ->select(
                'useraccount.*',
                'state.stateName',
                'state.iso2',
                'city.cityName as districtName',
                'taluka.cityName as talukaName',
                'city.cityName'
            )
            ->first();

        $accessoriesallotList = Accessoriesallot::leftJoin('accessoriesitem', 'accessoriesitem.id', '=', 'accessoriesallot.accessoriesitemId')
        ->select(
                'accessoriesallot.*',
                'accessoriesitem.itemName',
                'accessoriesitem.codeNo',
                'accessoriesitem.HSNCode',
        )
        ->where('accessoriesallot.leadId', $id)
        ->get();

        $amountInWords = $this->numberToWordsIndian($voucher->amount);

        return view('pages.lead_booking_print', [
            'lead' => $lead,
            'userCompany' => $userCompany,
            'branch' => $branch,
            'useraccount' => $useraccount,
            'accessoriesallotList' => $accessoriesallotList,
            'voucher' => $voucher,
            'amountInWords' => $amountInWords,
        ]);

    }

    public function stockTransferPrint($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        $transfer = DB::table('stocktransfer as st')
            ->leftJoin('branch as b', 'st.toBranchId', '=', 'b.id')
            ->leftJoin('state as s', 'b.stateId', '=', 's.id')
            ->leftJoin('city as district', 'b.districtId', '=', 'district.id')
            ->leftJoin('city as ct', 'b.cityId', '=', 'ct.id')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->select(
                'st.*', 
                'b.branchName', 
                'b.branchCode', 
                'b.address1',
                'b.address2',
                's.stateName',
                'district.cityName as districtName',
                'ct.cityName',
                'ua.accountName', 
                'ua.mobileNo', 
                )
            ->where('st.id', $id)
            ->first();

        if (!$transfer) abort(404);

        $items = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select(
                'std.*',
                'vi.itemName',
                'vi.codeNo as itemCode',
                'm.modelName',
                'v.variantName',
                'c.colourName'
            )
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0)
            ->get();

        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
                    ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();

        return view('pages.vehicle_stock_transfer_print', [
            'transfer' => $transfer,
            'items' => $items,
            'userCompany' => $userCompany,
        ]);

    }

    public function gatePassPrint($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }
    
        $companyId = Session::get('companyId');
    
        // ── Gate pass main record ───────────────────────────────────────────────
        $gatepass = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            ->leftJoin('employee as em', 'em.id', '=', 'gp.workshopManager')
            ->where('gp.id', $id)
            ->where('gp.companyId', $companyId)
            ->where('gp.delete', 0)
            ->select(
                'gp.*',
                'em.name as workshopManagerName',
                DB::raw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') as gatePassDate"),
                DB::raw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') as gatePassTime"),
                DB::raw("COALESCE(m.modelName,   gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName,  gp.customColourName)  as colourName")
            )
            ->first();
    
        if (!$gatepass) {
            abort(404, "Record not found");
        }
    
        // ── Company details (same as job card) ──────────────────────────────────
        $userCompany = UserCompany::leftJoin('state', 'state.id', '=', 'usercompany.stateId')
            ->leftJoin('city', 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();
    
        // ── Customer voice rows ──────────────────────────────────────────────────
        $voices = DB::table('gatepassvoice')
            ->where('gatepassId', $id)
            ->where('companyId', $companyId)
            ->pluck('voiceText');
    
        // ── Checklist (Yes/No) ───────────────────────────────────────────────────
        $checklist = [
            'Front Tyre Pressure' => $gatepass->frontTyrePressure,
            'Rear Tyre Pressure'  => $gatepass->rearTyrePressure,
            'Screw Missing'       => $gatepass->screwMissing,
            'Charger'             => $gatepass->charger,
            'Manual'              => $gatepass->manual,
            'LH Mirror'           => $gatepass->lhMirror,
            'RH Mirror'           => $gatepass->rhMirror,
            'Rear Number Plate'   => $gatepass->rearNumberPlate,
            'Key'                 => $gatepass->key,
            'Kitchen'             => $gatepass->kitchen,
            'Floor Mate'          => $gatepass->floorMate,
            'Seat Cover'          => $gatepass->seatCover,
            'Helmet'              => $gatepass->helmet,
            'Boot Space Clear'    => $gatepass->bootSpaceClear,
            'Front Number Plate'  => $gatepass->frontNumberPlate,
        ];
    
        // ── Vehicle images → base64 for DomPDF (same pattern as job card) ───────
        $imgDefs = [
            'frontImage'          => 'Front',
            'rearImage'           => 'Rear',
            'lhSideImage'         => 'LH Side',
            'rhSideImage'         => 'RH Side',
            'odoMeterImage'       => 'Odo Meter',
            'bootSpaceImage'      => 'Boot Space',
            'chassisNoImage'      => 'Chassis No',
            'motorNoImage'        => 'Motor No',
            'batteryNoImage'      => 'Battery No',
            'chargerNoImage'      => 'Charger No',
            'registrationNoImage' => 'Registration No',
            'kmReadingImage'      => 'KM Reading',
        ];
    
        $vehicleImages = [];
        foreach ($imgDefs as $field => $label) {
            $path   = $gatepass->$field ?? null;
            $base64 = null;
    
            if ($path) {
                $fullPath = public_path($path);
                if (file_exists($fullPath)) {
                    $ext    = pathinfo($fullPath, PATHINFO_EXTENSION);
                    $data   = file_get_contents($fullPath);
                    $base64 = 'data:image/' . $ext . ';base64,' . base64_encode($data);
                }
            }
    
            $vehicleImages[] = [
                'label'  => $label,
                'base64' => $base64,
            ];
        }
    
        return view('pages.gate_pass_print', [
            'gatepass'      => $gatepass,
            'userCompany'   => $userCompany,
            'voices'        => $voices,
            'checklist'     => $checklist,
            'vehicleImages' => $vehicleImages,
        ]);
    }

    public function directSalesPrint($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        // ── Direct sales main record ──
        $sales = DB::table('directsales')
            ->where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$sales) {
            abort(404, "Record not found");
        }

        // ── Items (vehicle details ke saath) ──
        $items = DB::table('directsalesdetails as dsd')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'dsd.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'pd.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select([
                'dsd.*',
                'vi.itemName',
                'vi.codeNo',
                'vi.HSNCode',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'pd.chassisNo',
                'pd.motorNo',
                'pd.batteryNo',
                'pd.chargerNo',
                'pd.keyNo',
            ])
            ->where('dsd.directsalesId', $id)
            ->where('dsd.companyId', $companyId)
            ->where('dsd.delete', 0)
            ->get();

        // ── Company ──
        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
            ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select('usercompany.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        // ── Buyer ──
        $useraccount = Useraccount::leftJoin("state", 'state.id', '=', 'useraccount.stateId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin("city as district", 'district.id', '=', 'useraccount.districtId')
            ->leftJoin("city as taluka", 'taluka.id', '=', 'useraccount.talukaId')
            ->where('useraccount.companyId', $companyId)
            ->where('useraccount.id', $sales->useraccountId)
            ->select(
                'useraccount.*',
                'state.stateName',
                'state.iso2',
                'district.cityName as districtName',
                'taluka.cityName as talukaName',
                'city.cityName'
            )
            ->first();

        // ── Totals / words ──
        $grandTotal = round((float) $sales->groundTotal);
        $totalTax   = (float) $sales->cgstAmount + (float) $sales->sgstAmount + (float) $sales->igstAmount;

        $amountInWords = $this->numberToWordsIndian($grandTotal);
        $taxInWords    = $this->numberToWordsIndian($totalTax);

        return view('pages.direct_sales_invoice_print', [
            'sales'         => $sales,
            'items'         => $items,
            'userCompany'   => $userCompany,
            'useraccount'   => $useraccount,
            'amountInWords' => $amountInWords,
            'taxInWords'    => $taxInWords,
        ]);
    }

}