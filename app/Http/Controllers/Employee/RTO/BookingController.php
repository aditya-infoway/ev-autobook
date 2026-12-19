<?php

namespace App\Http\Controllers\Employee\RTO;

use App\Http\Controllers\Controller;
use App\Models\Booking;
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
        return view('employee.rto.vehicle_delivery');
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
                'b.dmsInvoiceNo',
                'b.policyNo',
                'b.companyName',
                'b.rtoApplicationNo',
                'b.rtoRegistrationNo',
                'b.dmsInvoiceFile',
                'b.insurancePDF',
                'b.rcBook',
                'b.extendedWarrantyBattery',
                'b.extendedWarrantyBatteryImage',
                'b.extendedWarrantyCertificate',
                'b.subsidyToken',
                'b.subsidyAcknowledge',
                'b.subsidyStatus',
                'b.numberPlateFitment',
                'b.frontNumberPlateImage',
                'b.rearNumberPlateImage',
                'b.invoiceStepStatus',
                'b.insuranceStepStatus',
                'b.rtoStepStatus',
                'b.warrantyStepStatus',
                'b.subsidyStepStatus',
                'b.hsrpStepStatus',
                'b.rtoDocumentAdd',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("DATE_FORMAT(b.dmsInvoiceDate, '%d-%m-%Y') as dmsInvoiceDate"),
                DB::raw("DATE_FORMAT(b.insuranceDate, '%d-%m-%Y') as insuranceDate"),
                DB::raw("DATE_FORMAT(b.dueDate, '%d-%m-%Y') as dueDate"),
                DB::raw("DATE_FORMAT(b.rtoApplicationDate, '%d-%m-%Y') as rtoApplicationDate"),
                DB::raw("DATE_FORMAT(b.rtoRegistrationDate, '%d-%m-%Y') as rtoRegistrationDate"),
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
                'rtoDocumentAdd' => $r->rtoDocumentAdd,
                'branchName' => $r->branchName,
                'vehicleDeliveryCreatedType' => $r->vehicleDeliveryCreatedType,
                'createdByName' => $r->createdByName,
                'dmsInvoiceNo' => $r->dmsInvoiceNo, 'dmsInvoiceDate' => $r->dmsInvoiceDate, 'dmsInvoiceFile' => $r->dmsInvoiceFile,
                'policyNo' => $r->policyNo, 'companyName' => $r->companyName,
                'insuranceDate' => $r->insuranceDate, 'dueDate' => $r->dueDate, 'insurancePDF' => $r->insurancePDF,
                'rtoApplicationNo' => $r->rtoApplicationNo, 'rtoApplicationDate' => $r->rtoApplicationDate,
                'rtoRegistrationNo' => $r->rtoRegistrationNo, 'rtoRegistrationDate' => $r->rtoRegistrationDate,
                'rcBook' => $r->rcBook,
                'extendedWarrantyBattery' => $r->extendedWarrantyBattery,
                'extendedWarrantyBatteryImage' => $r->extendedWarrantyBatteryImage,
                'extendedWarrantyCertificate' => $r->extendedWarrantyCertificate,
                'subsidyToken' => $r->subsidyToken, 'subsidyAcknowledge' => $r->subsidyAcknowledge, 'subsidyStatus' => $r->subsidyStatus,
                'numberPlateFitment' => $r->numberPlateFitment,
                'frontNumberPlateImage' => $r->frontNumberPlateImage, 'rearNumberPlateImage' => $r->rearNumberPlateImage,
                'steps' => [
                    'invoice'   => (int) $r->invoiceStepStatus,
                    'insurance' => (int) $r->insuranceStepStatus,
                    'rto'       => (int) $r->rtoStepStatus,
                    'warranty'  => (int) $r->warrantyStepStatus,
                    'subsidy'   => (int) $r->subsidyStepStatus,
                    'hsrp'      => (int) $r->hsrpStepStatus,
                ],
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

        return view('employee.rto.vehicle_delivery_view', compact('lead', 'booking', 'receivedPayment'));
    }

    public function rtoDocumentAdd(Request $request)
    {
        $companyId  = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        try {
            $leadId = (int) Crypt::decryptString($request->encrypted_id);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid ID'], 404);
        }

        $booking = Booking::where('leadId', $leadId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$booking) {
            return response()->json(['error' => 'Booking not found.'], 404);
        }

        // file field => filename prefix
        $fileFields = [
            'dmsInvoiceFile'               => 'dms_',
            'insurancePDF'                 => 'insurance_',
            'rcBook'                       => 'rc_',
            'extendedWarrantyBatteryImage' => 'ewb_',
            'extendedWarrantyCertificate'  => 'ewc_',
            'subsidyAcknowledge'           => 'subsidy_',
            'frontNumberPlateImage'        => 'frontplate_',
            'rearNumberPlateImage'         => 'rearplate_',
        ];

        $dateFields = ['dmsInvoiceDate','insuranceDate','dueDate','rtoApplicationDate','rtoRegistrationDate'];

        $stepFields = [
            'invoice'   => ['dmsInvoiceNo','dmsInvoiceDate','dmsInvoiceFile'],
            'insurance' => ['policyNo','companyName','insuranceDate','dueDate','insurancePDF'],
            'rto'       => ['rtoApplicationNo','rtoApplicationDate','rtoRegistrationNo','rtoRegistrationDate','rcBook'],
            'warranty'  => ['extendedWarrantyBattery','extendedWarrantyBatteryImage','extendedWarrantyCertificate'],
            'subsidy'   => ['subsidyToken','subsidyAcknowledge','subsidyStatus'],
            'hsrp'      => ['numberPlateFitment','frontNumberPlateImage','rearNumberPlateImage'],
        ];

        // ---- sirf wahi steps jinme user ne data add kiya (client se aate hain) ----
        $touchedSteps = json_decode($request->input('touchedSteps', '[]'), true);
        $touchedSteps = array_values(array_intersect(array_keys($stepFields), is_array($touchedSteps) ? $touchedSteps : []));

        if (empty($touchedSteps)) {
            return response()->json(['error' => 'Please add data in at least one step.'], 422);
        }

        $subsidyYes = $request->subsidyToken === 'Yes';
        $hsrpYes    = $request->numberPlateFitment === 'Yes';

        // ---- validation: sirf touched steps ki fields ----
        $fileRule = 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120';
        $rules = [];

        foreach ($touchedSteps as $s) {
            foreach ($stepFields[$s] as $f) {
                $needed = true;
                if ($s === 'subsidy' && $f !== 'subsidyToken')       $needed = $subsidyYes;
                if ($s === 'hsrp'    && $f !== 'numberPlateFitment') $needed = $hsrpYes;

                $parts = [];
                if ($needed) {
                    // file pehle se saved hai to dobara upload zaruri nahi
                    $parts[] = (isset($fileFields[$f]) && filled($booking->$f)) ? 'nullable' : 'required';
                } else {
                    $parts[] = 'nullable';
                }

                if (isset($fileFields[$f]))    $parts[] = $fileRule;
                if (in_array($f, $dateFields)) $parts[] = 'date_format:d-m-Y';
                if ($f === 'subsidyToken' || $f === 'numberPlateFitment') $parts[] = 'in:Yes,No';
                if ($f === 'subsidyStatus')    $parts[] = 'in:Approved,Rejected';

                $rules[$f] = implode('|', $parts);
            }
        }

        $request->validate($rules, [
            '*.required'    => 'This field is required',
            '*.mimes'       => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            '*.max'         => 'File size must not exceed 5MB',
            '*.date_format' => 'Invalid date format (dd-mm-yyyy)',
        ]);

        // ---- file upload (sirf touched steps ki files) ----
        $files = [];
        foreach ($touchedSteps as $s) {
            foreach ($stepFields[$s] as $f) {
                if (!isset($fileFields[$f])) continue;

                if ($request->hasFile($f)) {
                    $file     = $request->file($f);
                    $filename = time() . '_' . $fileFields[$f] . $file->getClientOriginalName();
                    $file->move(public_path('upload/rto'), $filename);
                    $files[$f] = 'upload/rto/' . $filename;
                } else {
                    $files[$f] = $booking->$f ?? '';
                }
            }
        }

        $parseDate = fn ($d) => empty($d) ? null : Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d');

        // ---- update data: sirf touched steps ----
        $data = [];

        foreach ($touchedSteps as $s) {

            // Subsidy: Yes ya No (koi bhi) select karke save => Complete
            if ($s === 'subsidy') {
                $data['subsidyToken']       = $request->subsidyToken;
                $data['subsidyAcknowledge'] = $subsidyYes ? $files['subsidyAcknowledge'] : '';
                $data['subsidyStatus']      = $subsidyYes ? $request->subsidyStatus : null;
                $data['subsidyStepStatus']  = 1;
                continue;
            }

            // HSRP: Yes ya No (koi bhi) select karke save => Complete
            if ($s === 'hsrp') {
                $data['numberPlateFitment']    = $request->numberPlateFitment;
                $data['frontNumberPlateImage'] = $hsrpYes ? $files['frontNumberPlateImage'] : '';
                $data['rearNumberPlateImage']  = $hsrpYes ? $files['rearNumberPlateImage'] : '';
                $data['hsrpStepStatus']        = 1;
                continue;
            }

            // invoice / insurance / rto / warranty
            foreach ($stepFields[$s] as $f) {
                if (isset($fileFields[$f]))        $data[$f] = $files[$f];
                elseif (in_array($f, $dateFields)) $data[$f] = $parseDate($request->input($f));
                else                               $data[$f] = $request->input($f) ?: '';
            }
            $data[$s . 'StepStatus'] = 1;   // saari fields validate ho chuki => Complete
        }

        $data['documentCreatedBy']   = $employeeId;
        $data['documentCreatedType'] = 'RTO';
        $data['rtoDocumentAdd']      = 1;

        $booking->update($data);

        return response()->json(['success' => 'RTO Document saved successfully.']);
    }

    public function rtoRegister()
    {
        return view('employee.rto.rto_register');
    }

    public function rtoRegisterGetData(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'b.documentCreatedBy')
                    ->where('b.documentCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'b.documentCreatedBy')
                        ->whereIn('b.documentCreatedType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'b.documentCreatedBy')
                    ->whereNotIn('b.documentCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id',
                'l.quotationNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'b.bookingNo',
                'b.nomineeName',
                'b.relationNominee',
                'b.dmsInvoiceNo',
                'b.policyNo',
                'b.companyName',
                'b.rtoApplicationNo',
                'b.rtoRegistrationNo',
                'b.dmsInvoiceFile',
                'b.insurancePDF',
                'b.rcBook',
                'b.extendedWarrantyBattery',
                'b.extendedWarrantyBatteryImage',
                'b.extendedWarrantyCertificate',
                'b.subsidyToken',
                'b.subsidyAcknowledge',
                'b.subsidyStatus',
                'b.numberPlateFitment',
                'b.frontNumberPlateImage',
                'b.rearNumberPlateImage',
                'b.invoiceStepStatus',
                'b.insuranceStepStatus',
                'b.rtoStepStatus',
                'b.warrantyStepStatus',
                'b.subsidyStepStatus',
                'b.hsrpStepStatus',
                'b.documentCreatedType',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("DATE_FORMAT(b.dmsInvoiceDate, '%d-%m-%Y') as dmsInvoiceDate"),
                DB::raw("DATE_FORMAT(b.insuranceDate, '%d-%m-%Y') as insuranceDate"),
                DB::raw("DATE_FORMAT(b.dueDate, '%d-%m-%Y') as dueDate"),
                DB::raw("DATE_FORMAT(b.rtoApplicationDate, '%d-%m-%Y') as rtoApplicationDate"),
                DB::raw("DATE_FORMAT(b.rtoRegistrationDate, '%d-%m-%Y') as rtoRegistrationDate"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('b.delete', 0)
            ->where('b.isBooking', 1)
            ->where('b.rtoDocumentAdd', 1); // <-- Sirf jinme document add hua hai

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                    ->orWhere('m.modelName', 'like', "%{$search}%")
                    ->orWhere('v.variantName', 'like', "%{$search}%")
                    ->orWhere('c.colourName', 'like', "%{$search}%")
                    ->orWhere('ua.accountName', 'like', "%{$search}%")
                    ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                    ->orWhere('ct.cityName', 'like', "%{$search}%")
                    ->orWhere('b.bookingNo', 'like', "%{$search}%")
                    ->orWhere('b.dmsInvoiceNo', 'like', "%{$search}%")
                    ->orWhere('b.policyNo', 'like', "%{$search}%")
                    ->orWhere('b.rtoApplicationNo', 'like', "%{$search}%")
                    ->orWhere('b.rtoRegistrationNo', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0 => 'l.id', 1 => 'm.modelName', 4 => 'ua.accountName'];
        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

        $rows = $base->orderBy($orderBy, $orderDir)
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            return [
                'quotationNo' => $r->quotationNo,
                'bookingNo' => $r->bookingNo,
                'bookingDate' => $r->bookingDate,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,

                'nomineeName' => $r->nomineeName,
                'nomineeDateOfBirth' => $r->nomineeDateOfBirth,
                'relationNominee' => $r->relationNominee,

                'dmsInvoiceNo' => $r->dmsInvoiceNo,
                'dmsInvoiceDate' => $r->dmsInvoiceDate,
                'dmsInvoiceFile' => $r->dmsInvoiceFile ? asset($r->dmsInvoiceFile) : null,

                'policyNo' => $r->policyNo,
                'companyName' => $r->companyName,
                'insuranceDate' => $r->insuranceDate,
                'dueDate' => $r->dueDate,
                'insurancePDF' => $r->insurancePDF ? asset($r->insurancePDF) : null,

                'rtoApplicationNo' => $r->rtoApplicationNo,
                'rtoApplicationDate' => $r->rtoApplicationDate,
                'rtoRegistrationNo' => $r->rtoRegistrationNo,
                'rtoRegistrationDate' => $r->rtoRegistrationDate,
                'rcBook' => $r->rcBook ? asset($r->rcBook) : null,

                'extendedWarrantyBattery'      => $r->extendedWarrantyBattery,
                'extendedWarrantyBatteryImage' => $r->extendedWarrantyBatteryImage ? asset($r->extendedWarrantyBatteryImage) : null,
                'extendedWarrantyCertificate'  => $r->extendedWarrantyCertificate ? asset($r->extendedWarrantyCertificate) : null,

                'subsidyToken'       => $r->subsidyToken,
                'subsidyAcknowledge' => $r->subsidyAcknowledge ? asset($r->subsidyAcknowledge) : null,
                'subsidyStatus'      => $r->subsidyStatus,

                'numberPlateFitment'    => $r->numberPlateFitment,
                'frontNumberPlateImage' => $r->frontNumberPlateImage ? asset($r->frontNumberPlateImage) : null,
                'rearNumberPlateImage'  => $r->rearNumberPlateImage ? asset($r->rearNumberPlateImage) : null,

                'documentCreatedType' => $r->documentCreatedType,
                'createdByName' => $r->createdByName,

                'steps' => [
                    'invoice'   => (int) $r->invoiceStepStatus,
                    'insurance' => (int) $r->insuranceStepStatus,
                    'rto'       => (int) $r->rtoStepStatus,
                    'warranty'  => (int) $r->warrantyStepStatus,
                    'subsidy'   => (int) $r->subsidyStepStatus,
                    'hsrp'      => (int) $r->hsrpStepStatus,
                ],
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

}