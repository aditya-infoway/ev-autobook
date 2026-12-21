<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelItem;
use App\Models\Useraccount;
use App\Models\Profession;
use App\Models\Enquirytype;
use App\Models\Enquirysource;
use App\Models\Finance;
use App\Models\Banker;
use App\Models\Branch;
use App\Models\City;
use App\Models\Lead;
use App\Models\Leadhistory;
use App\Models\Payment;
use App\Models\Colour;
use App\Models\UserCompany;
use App\Models\Variant;
use App\Models\Testdrive;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Financescheme;
use App\Models\PurchaseDetail;
use App\Models\Scheme;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Concerns\ExportsExcel;

class LeadController extends Controller
{
    use ExportsExcel;

    public function index()
    {
        $companyId = Session::get('companyId');

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('modelName')
            ->get();

        $enquirysourceList = Enquirysource::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('source')
            ->get();

        $citys = City::orderBy('cityName', 'ASC')
            ->get();

        // NEW: filter dropdowns
        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();

        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('branchName')->get(['id', 'branchName']);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        return view('pages.create_lead', compact(
            'modelsList', 'citys', 'enquirysourceList',
            'variantList', 'colourList', 'branchList',
            'usercompany'
        ));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // direct column map
        $columnMap = [
            'leadNo'       => 'l.leadNo',
            'customerName' => 'l.customerName',
            'mobileNo'     => 'l.mobileNo',
            'address'      => 'l.address',
            'cityName'     => 'ct.cityName',
            'modelName'    => 'm.modelName',
            'variantName'  => 'v.variantName',
            'colourName'   => 'c.colourName',
            'source'       => 'es.source',
            'createdType'  => 'l.createdType',
        ];

        // dropdown fields -> exact match
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'source', 'createdType'];

        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('city as ct', 'l.cityId', '=', 'ct.id')
            ->leftJoin('enquirysource as es', 'l.enquirysourceId', '=', 'es.id')
            ->leftJoin('branch as brn', 'l.branchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'l.createdBy')
                    ->where('l.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                $join->on('br.id', '=', 'l.createdBy')
                    ->whereIn('l.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'l.createdBy')
                    ->whereNotIn('l.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id',
                'l.leadNo',
                'l.quotationNo',
                'l.customerName',
                'l.mobileNo',
                'l.address',
                'l.createdType',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ct.cityName',
                'es.source',
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0);

        $total = (int) $base->count();

        // ---- global search (DataTable default) ----
        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ct.cityName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('es.source', 'like', "%{$search}%")
                ->orWhere('l.leadNo', 'like', "%{$search}%")
                ->orWhere('l.customerName', 'like', "%{$search}%")
                ->orWhere('l.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.address', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw("DATE_FORMAT(l.date, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // ---- NEW: Entry date range filter (This Month default from frontend) ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('l.date', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        // ---- Sidebar multi-select filters ----
        $filters = $request->input('filters', []);

        $multiMap = [
            'modelName'   => 'm.modelName',
            'variantName' => 'v.variantName',
            'colourName'  => 'c.colourName',
            'source'      => 'es.source',
            'createdType' => 'l.createdType',
            'cityName'    => 'ct.cityName',
        ];

        foreach ($multiMap as $key => $column) {
            $vals = array_values(array_filter((array) ($filters[$key] ?? []), fn($v) => $v !== ''));
            if (!empty($vals)) {
                $base->whereIn($column, $vals);
            }
        }

        // Branch ("main" = company ka main branch)
        $branchVals = array_values(array_filter((array) ($filters['branchName'] ?? []), fn($v) => $v !== ''));
        if (!empty($branchVals)) {
            $base->where(function ($q) use ($branchVals) {
                $ids = array_filter($branchVals, fn($v) => $v !== 'main');
                if (in_array('main', $branchVals)) {
                    $q->whereNull('brn.id');
                }
                if (!empty($ids)) {
                    $q->orWhereIn('brn.id', $ids);
                }
            });
        }

        // Quotation status (dono select ho to filter nahi lagega)
        $qs = (array) ($filters['quotationStatus'] ?? []);
        if (count($qs) === 1) {
            if ($qs[0] === 'Generated') {
                $base->whereNotNull('l.quotationNo')->where('l.quotationNo', '!=', '');
            } else {
                $base->where(function ($q) {
                    $q->whereNull('l.quotationNo')->orWhere('l.quotationNo', '');
                });
            }
        }

        if ((int) $request->input('export') === 1) {
            return $this->exportLeadExcel($base);
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'l.customerName', 5=>'l.mobileNo', 6=>'l.date'];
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
                'leadNo' => $r->leadNo,
                'quotationNo' => $r->quotationNo,
                'customerName' => $r->customerName,
                'mobileNo' => $r->mobileNo ?? '',
                'address' => $r->address,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'source' => $r->source,
                'cityName' => $r->cityName,
                'branchName' => $r->branchName,
                'date' => $r->date,
                'createdType' => $r->createdType,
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

    public function getDataOld(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        // direct column map
        $columnMap = [
            'leadNo'       => 'l.leadNo',
            'customerName' => 'l.customerName',
            'mobileNo'     => 'l.mobileNo',
            'address'      => 'l.address',
            'cityName'     => 'ct.cityName',
            'modelName'    => 'm.modelName',
            'variantName'  => 'v.variantName',
            'colourName'   => 'c.colourName',
            'source'       => 'es.source',
            'createdType'  => 'l.createdType',
        ];

        // dropdown fields -> exact match
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'source', 'createdType'];

        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('city as ct', 'l.cityId', '=', 'ct.id')
            ->leftJoin('enquirysource as es', 'l.enquirysourceId', '=', 'es.id')
            ->leftJoin('branch as brn', 'l.branchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'l.createdBy')
                    ->where('l.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                $join->on('br.id', '=', 'l.createdBy')
                    ->whereIn('l.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'l.createdBy')
                    ->whereNotIn('l.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id',
                'l.leadNo',
                'l.quotationNo',
                'l.customerName',
                'l.mobileNo',
                'l.address',
                'l.createdType',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ct.cityName',
                'es.source',
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0);

        $total = (int) $base->count();

        // ---- global search (DataTable default) ----
        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ct.cityName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('es.source', 'like', "%{$search}%")
                ->orWhere('l.leadNo', 'like', "%{$search}%")
                ->orWhere('l.customerName', 'like', "%{$search}%")
                ->orWhere('l.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.address', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw("DATE_FORMAT(l.date, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // ---- NEW: Entry date range filter (This Month default from frontend) ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('l.date', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        // ---- dropdown/input field filter ----
        if ($searchField === 'leadDate' && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                $base->whereBetween('l.date', [$from, $to]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
        elseif ($searchField === 'branchName' && $searchValue !== '') {
            if ($searchValue === 'main') {
                $base->whereNull('brn.id');
            } else {
                $base->where('brn.id', $searchValue); // dropdown value = branch id
            }
        }
        elseif ($searchField === 'createdByName' && $searchValue !== '') {
            $base->whereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'quotationStatus' && $searchValue !== '') {
            if ($searchValue === 'Generated') {
                $base->whereNotNull('l.quotationNo')->where('l.quotationNo', '!=', '');
            } else { // Pending
                $base->where(function ($q) {
                    $q->whereNull('l.quotationNo')->orWhere('l.quotationNo', '');
                });
            }
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $column = $columnMap[$searchField];
            if (in_array($searchField, $exactMatchFields)) {
                $base->where($column, $searchValue);
            } else {
                $base->where($column, 'like', "%{$searchValue}%");
            }
        }

        if ((int) $request->input('export') === 1) {
            return $this->exportLeadExcel($base);
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'l.customerName', 5=>'l.mobileNo', 6=>'l.date'];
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
                'leadNo' => $r->leadNo,
                'quotationNo' => $r->quotationNo,
                'customerName' => $r->customerName,
                'mobileNo' => $r->mobileNo ?? '',
                'address' => $r->address,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'source' => $r->source,
                'cityName' => $r->cityName,
                'branchName' => $r->branchName,
                'date' => $r->date,
                'createdType' => $r->createdType,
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

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $leadNo = $this->generateLeadNo($companyId);

        $lead = Lead::create([
            'companyId' => $companyId,
            'companyyearId' => $companyyearId,
            'date' => Carbon::today()->toDateString(),
            'leadNo' => $leadNo,
            'modelsId' => $request->modelsId,
            'variantId' => $request->variantId,
            'colourId' => $request->colourId,
            'enquirysourceId' => $request->enquirysourceId,
            'cityId' => $request->cityId,
            'address' => $request->address,
            'customerName' => $request->customerName,
            'mobileNo' => $request->mobileNo,

            'createdBy' => $companyId,
            'createdType' => 'Super Admin',
        ]);

        return response()->json(['success' => 'Lead added successfully.']);
    }

    public function quotation()
    {
        $companyId = Session::get('companyId');

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();

        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();

        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('branchName')->get(['id', 'branchName']);

        $employeeList = Employee::where('companyId', $companyId)
            ->where('delete', 0)->whereIn('roleId', [2, 3, 4])->orderBy('name')->get(['id', 'name']);

        $citys = City::orderBy('cityName', 'ASC')->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        return view('pages.quotation', compact(
            'modelsList', 'usercompany', 'variantList', 'colourList', 'branchList', 'employeeList','citys','usercompany'
        ));
    }

    public function addQuotation()
    {
        $companyId = Session::get('companyId');

        $leadList = Lead::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('createQuotation', 0)
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $professionList = Profession::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('professionName')
            ->get();

        $enquirytypeList = Enquirytype::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('type')
            ->get();

        $enquirysourceList = Enquirysource::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('source')
            ->get();

        $bankerList = Banker::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('bankerName')
            ->get();

        $financeschemeList = Financescheme::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('schemeName')
            ->get();

        $financeList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [36, 37])
            ->orderBy('accountName')
            ->get();

        $employeeList = Employee::leftJoin('role', 'role.id', '=', 'employee.roleId')
            ->whereIn('employee.roleId', [2, 3, 4])
            ->where('employee.companyId', $companyId)
            ->orderBy('employee.name')
            ->where('employee.delete', false)
            ->get(['employee.id', 'employee.name', 'role.roleName']);

        return view('pages.create_quotation', compact('leadList', 'usercompany', 'professionList', 'enquirytypeList', 'enquirysourceList', 'financeList', 'bankerList', 'financeschemeList', 'employeeList'));
    }

    public function quotationData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        // Simple direct-column fields (exact/LIKE match)
        $columnMap = [
            'quotationNo'   => 'l.quotationNo',
            'customerName'  => 'l.customerName',
            'mobileNo'      => 'l.mobileNo',
            'cityName'      => 'ct.cityName',
            'modelName'     => 'm.modelName',
            'variantName'   => 'v.variantName',
            'colourName'    => 'c.colourName',
            'executiveName' => 'em.name',
            'paymentType'   => 'l.paymentType',
            'createdType'   => 'l.quotationCreatedType',
            'followUpStatus'=> 'l.callResponse',
            'leadStatus'    => 'l.leadStatus',
        ];

        // Exact-match dropdown fields
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'executiveName',
                      'paymentType', 'createdType', 'followUpStatus', 'leadStatus'];

        // base query: join with category to get categoryName
        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('city as ct', 'l.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin("company as cm", 'l.companyId', '=', 'cm.id')
            ->leftJoin("employee as em", 'l.salesexecutiveId', '=', 'em.id')
            ->leftJoin('branch as brn', 'l.quotationBranchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'l.quotationCreatedBy')
                    ->where('l.quotationCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'l.quotationCreatedBy')
                        ->whereIn('l.quotationCreatedType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'l.quotationCreatedBy')
                    ->whereNotIn('l.quotationCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS paymentAmount
                    FROM payment
                    GROUP BY leadId
                ) p
            "), 'p.leadId', '=', 'l.id')
            ->select([
                'l.id',
                'l.customerName',
                'l.mobileNo',
                'ct.cityName',
                'l.leadStatus',
                'l.enquiryStatus',
                'l.quotationNo',
                'l.callResponse',
                'l.totalAmount',
                'l.paymentType',
                'l.dmsEnquiryNo',
                'l.quotationCreatedType',
                'm.modelName',
                'v.variantName',
                'v.brochure',
                'c.colourName',
                'cm.invoiceType',
                'em.name as salesexecutiveName',
                DB::raw("COALESCE(p.paymentAmount, 0) AS paymentAmount"),
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("EXISTS(SELECT 1 FROM booking bk WHERE bk.leadId = l.id AND bk.`delete` = 0 AND bk.isBooking = 1) as isDelivered"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.createQuotation', 1)
            ->where('l.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('l.customerName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('l.dmsEnquiryNo', 'like', "%{$search}%")
                ->orWhere('l.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('em.name', 'like', "%{$search}%")
                ->orWhere('l.paymentType', 'like', "%{$search}%")
                ->orWhere('l.leadStatus', 'like', "%{$search}%")
                ->orWhere('l.callResponse', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw(
                    "DATE_FORMAT(l.quotationData, '%d-%m-%Y') LIKE ?",
                    ["%{$search}%"]
                )
                ->orWhereRaw(
                    "DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') LIKE ?",
                    ["%{$search}%"]
                )
                ->orWhereRaw(
                    "DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') LIKE ?",
                    ["%{$search}%"]
                )
                ->orWhereRaw(
                    "DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') LIKE ?",
                    ["%{$search}%"]
                );

            });
        }

        // ---- NEW: Entry date range filter on quotation date ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('l.quotationData', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        // ---- Purchase date range (sidebar) ----
        $purchaseFrom = $request->input('purchaseFrom', '');
        $purchaseTo   = $request->input('purchaseTo', '');

        if ($purchaseFrom && $purchaseTo) {
            try {
                $pFrom = Carbon::createFromFormat('d-m-Y', $purchaseFrom)->startOfDay();
                $pTo   = Carbon::createFromFormat('d-m-Y', $purchaseTo)->endOfDay();
                $base->whereBetween('l.expectedPurchaseDate', [$pFrom, $pTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        // ---- Sidebar multi-select filters ----
        $filters = $request->input('filters', []);

        $multiMap = [
            'modelName'      => 'm.modelName',
            'variantName'    => 'v.variantName',
            'colourName'     => 'c.colourName',
            'cityName'       => 'ct.cityName',
            'executiveName'  => 'em.name',
            'paymentType'    => 'l.paymentType',
            'createdType'    => 'l.quotationCreatedType',
            'followUpStatus' => 'l.callResponse',
            'leadStatus'     => 'l.leadStatus',
        ];

        foreach ($multiMap as $key => $column) {
            $vals = array_values(array_filter((array) ($filters[$key] ?? []), fn($v) => $v !== ''));
            if (!empty($vals)) {
                $base->whereIn($column, $vals);
            }
        }

        // Branch ("main" = company ka main branch)
        $branchVals = array_values(array_filter((array) ($filters['branchName'] ?? []), fn($v) => $v !== ''));
        if (!empty($branchVals)) {
            $base->where(function ($q) use ($branchVals) {
                $ids = array_filter($branchVals, fn($v) => $v !== 'main');
                if (in_array('main', $branchVals)) {
                    $q->whereNull('brn.id');
                }
                if (!empty($ids)) {
                    $q->orWhereIn('brn.id', $ids);
                }
            });
        }

        $filtered = (int) $base->count();

        if ((int) $request->input('export') === 1) {
            return $this->exportQuotationExcel($base);
        }

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'ua.accountName', 5=>'ua.mobileNo', 6=>'ua.address1'];
        $orderBy = 'l.quotationNo';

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
                'leadStatus' => $r->leadStatus,
                'enquiryStatus' => $r->enquiryStatus,
                'quotationNo' => $r->quotationNo,
                'quotationData' => $r->quotationData,
                'paymentType' => $r->paymentType,
                'dmsEnquiryNo' => $r->dmsEnquiryNo ?? '',
                'callResponse' => $r->callResponse,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'brochure'    => $r->brochure ?? '',
                'colourName' => $r->colourName,
                'customerName' => $r->customerName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'invoiceType' => $r->invoiceType ?? '',
                'paymentAmount' => $r->paymentAmount ?? '0',
                'totalAmount' => $r->totalAmount ?? '0',
                'birthDate' => $r->birthDate ?? '',
                'dmsEnquiryDate' => $r->dmsEnquiryDate ?? '',
                'expectedPurchaseDate' => $r->expectedPurchaseDate ?? '',
                'expectedDeliveryTime' => $r->expectedDeliveryTime ?? '',
                'salesexecutiveName' => $r->salesexecutiveName ?? '',
                'branchName' => $r->branchName ?? '',
                'quotationCreatedType' => $r->quotationCreatedType ?? '',
                'createdByName' => $r->createdByName ?? '',
                'isDelivered' => (int) $r->isDelivered,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function quotationDataOld(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        // Simple direct-column fields (exact/LIKE match)
        $columnMap = [
            'quotationNo'   => 'l.quotationNo',
            'customerName'  => 'l.customerName',
            'mobileNo'      => 'l.mobileNo',
            'cityName'      => 'ct.cityName',
            'modelName'     => 'm.modelName',
            'variantName'   => 'v.variantName',
            'colourName'    => 'c.colourName',
            'executiveName' => 'em.name',
            'paymentType'   => 'l.paymentType',
            'createdType'   => 'l.quotationCreatedType',
            'followUpStatus'=> 'l.callResponse',
            'leadStatus'    => 'l.leadStatus',
        ];

        // Exact-match dropdown fields
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'executiveName',
                      'paymentType', 'createdType', 'followUpStatus', 'leadStatus'];

        // base query: join with category to get categoryName
        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('city as ct', 'l.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin("company as cm", 'l.companyId', '=', 'cm.id')
            ->leftJoin("employee as em", 'l.salesexecutiveId', '=', 'em.id')
            ->leftJoin('branch as brn', 'l.quotationBranchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'l.quotationCreatedBy')
                    ->where('l.quotationCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'l.quotationCreatedBy')
                        ->whereIn('l.quotationCreatedType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'l.quotationCreatedBy')
                    ->whereNotIn('l.quotationCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS paymentAmount
                    FROM payment
                    GROUP BY leadId
                ) p
            "), 'p.leadId', '=', 'l.id')
            ->select([
                'l.id',
                'l.customerName',
                'l.mobileNo',
                'ct.cityName',
                'l.leadStatus',
                'l.enquiryStatus',
                'l.quotationNo',
                'l.callResponse',
                'l.totalAmount',
                'l.paymentType',
                'l.dmsEnquiryNo',
                'l.quotationCreatedType',
                'm.modelName',
                'v.variantName',
                'v.brochure',
                'c.colourName',
                'cm.invoiceType',
                'em.name as salesexecutiveName',
                DB::raw("COALESCE(p.paymentAmount, 0) AS paymentAmount"),
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('l.companyId', $companyId)
            ->where('l.createQuotation', 1)
            ->where('l.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('l.customerName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('l.dmsEnquiryNo', 'like', "%{$search}%")
                ->orWhere('l.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('em.name', 'like', "%{$search}%")
                ->orWhere('l.paymentType', 'like', "%{$search}%")
                ->orWhere('l.leadStatus', 'like', "%{$search}%")
                ->orWhere('l.callResponse', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw(
                    "DATE_FORMAT(l.quotationData, '%d-%m-%Y') LIKE ?",
                    ["%{$search}%"]
                )
                ->orWhereRaw(
                    "DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') LIKE ?",
                    ["%{$search}%"]
                )
                ->orWhereRaw(
                    "DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') LIKE ?",
                    ["%{$search}%"]
                )
                ->orWhereRaw(
                    "DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') LIKE ?",
                    ["%{$search}%"]
                );

            });
        }

        // ---- NEW: Entry date range filter on quotation date ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('l.quotationData', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        if (in_array($searchField, ['quotationDate', 'purchaseDate']) && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();

                $dateColumn = $searchField === 'quotationDate' ? 'l.quotationData' : 'l.expectedPurchaseDate';
                $base->whereBetween($dateColumn, [$from, $to]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
        elseif ($searchField === 'deliveryTime' && $searchValue !== '') {
            $base->whereRaw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'branchName' && $searchValue !== '') {
            if ($searchValue === 'main') {
                $base->whereNull('brn.id');
            } else {
                $base->where('brn.id', $searchValue); // dropdown value = branch id
            }
        }
        elseif ($searchField === 'createdByName' && $searchValue !== '') {
            $base->whereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $column = $columnMap[$searchField];
            if (in_array($searchField, $exactMatchFields)) {
                $base->where($column, $searchValue);
            } else {
                $base->where($column, 'like', "%{$searchValue}%");
            }
        }

        $filtered = (int) $base->count();

        if ((int) $request->input('export') === 1) {
            return $this->exportQuotationExcel($base);
        }

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'ua.accountName', 5=>'ua.mobileNo', 6=>'ua.address1'];
        $orderBy = 'l.quotationNo';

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
                'leadStatus' => $r->leadStatus,
                'enquiryStatus' => $r->enquiryStatus,
                'quotationNo' => $r->quotationNo,
                'quotationData' => $r->quotationData,
                'paymentType' => $r->paymentType,
                'dmsEnquiryNo' => $r->dmsEnquiryNo ?? '',
                'callResponse' => $r->callResponse,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'brochure'    => $r->brochure ?? '',
                'colourName' => $r->colourName,
                'customerName' => $r->customerName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'invoiceType' => $r->invoiceType ?? '',
                'paymentAmount' => $r->paymentAmount ?? '0',
                'totalAmount' => $r->totalAmount ?? '0',
                'birthDate' => $r->birthDate ?? '',
                'dmsEnquiryDate' => $r->dmsEnquiryDate ?? '',
                'expectedPurchaseDate' => $r->expectedPurchaseDate ?? '',
                'expectedDeliveryTime' => $r->expectedDeliveryTime ?? '',
                'salesexecutiveName' => $r->salesexecutiveName ?? '',
                'branchName' => $r->branchName ?? '',
                'quotationCreatedType' => $r->quotationCreatedType ?? '',
                'createdByName' => $r->createdByName ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    private function exportLeadExcel($base)
    {
        $headings = [
            'Date', 'Lead ID', 'Customer Name', 'Mobile No', 'Address', 'City',
            'Model', 'Variant', 'Colour', 'Source', 'Branch',
            'Created By', 'Created Type', 'Quotation Status',
        ];
 
        $query = $base->orderBy('l.id', 'desc');
 
        return $this->downloadExcel(
            $this->exportFileName('lead_report'),
            $headings,
            $query,
            function ($r) {
                return [
                    $r->date,
                    $r->leadNo,
                    $r->customerName,
                    $r->mobileNo,
                    $r->address,
                    $r->cityName,
                    $r->modelName,
                    $r->variantName,
                    $r->colourName,
                    $r->source,
                    $r->branchName,
                    $r->createdByName,
                    $r->createdType,
                    (!empty($r->quotationNo)) ? 'Generated' : 'Pending',
                ];
            }
        );
    }
 
    private function exportQuotationExcel($base)
    {
        $headings = [
            'Q. No', 'Q. Date', 'Customer Name', 'Mobile No', 'City',
            'Model', 'Variant', 'Colour', 'Executive',
            'Purchase Date', 'Delivery Time', 'Payment Type',
            'Total Amount', 'Received Amount', 'Payment Status',
            'Follow-up', 'Lead Status', 'Enquiry Status',
            'Branch', 'Created By', 'Created Type',
        ];
 
        $query = $base->orderBy('l.id', 'desc');
 
        return $this->downloadExcel(
            $this->exportFileName('quotation_report'),
            $headings,
            $query,
            function ($r) {
                return [
                    $r->quotationNo,
                    $r->quotationData,
                    $r->customerName,
                    $r->mobileNo,
                    $r->cityName,
                    $r->modelName,
                    $r->variantName,
                    $r->colourName,
                    $r->salesexecutiveName,
                    $r->expectedPurchaseDate,
                    $r->expectedDeliveryTime,
                    $r->paymentType,
                    (float) $r->totalAmount,
                    (float) $r->paymentAmount,
                    $this->exportPaymentStatus(0, $r->paymentAmount, $r->totalAmount),
                    $r->callResponse,
                    $r->leadStatus,
                    $r->enquiryStatus,
                    $r->branchName,
                    $r->createdByName,
                    $r->quotationCreatedType,
                ];
            }
        );
    }

    public function quotationStore(Request $request)
    {
        $leadId    = $request->leadId;
        $companyId = Session::get('companyId');
    
        $leadData = Lead::where('id', $leadId)
                        ->where('companyId', $companyId)
                        ->where('delete', false)
                        ->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);
    
        $usercompany = UserCompany::where('companyId', $companyId)->first();
    
        // ── Date / Time helpers ─────────────────────────────────────────
        $parseDate = fn($d) => empty($d) ? null
            : \Carbon\Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d');
        $parseTime = fn($t) => empty($t) ? null
            : \Carbon\Carbon::createFromFormat('g:i A', $t)->format('H:i:s');
    
        // ── Frontend passes all row data as JSON ────────────────────────
        // rowData = {
        //   exShowroomPrice, exShowroomPriceTax,
        //   exShowroomSchemeId, exShowroomDiscount, exShowroomGstAmount, exShowroomPriceAmount,
        //   insurance, insuranceSchemeId, insuranceDiscount, insuranceGstAmount, insuranceAmount,
        //   roadSideAssistance, roadSideAssistanceTax,
        //   roadSideAssistanceSchemeId, roadSideAssistanceDiscount, roadSideAssistanceGstAmount, roadSideAssistanceAmount,
        //   RTORegistrationCharge, RTORegistrationChargeTax,
        //   RTORegistrationChargeSchemeId, RTORegistrationChargeDiscount, RTORegistrationChargeGstAmount, RTORegistrationChargeAmount,
        //   exWarranty3_2, exWarranty3_2Tax,
        //   exWarranty3_2SchemeId, exWarranty3_2Discount, exWarranty3_2GstAmount, exWarranty3_2Amount,
        //   hypothecationCharge, hypothecationChargeSchemeId, hypothecationChargeDiscount, hypothecationChargeGstAmount, hypothecationChargeAmount,
        //   hsrpCharge, hsrpChargeSchemeId, hsrpChargeDiscount, hsrpChargeGstAmount, hsrpChargeAmount,
        //   accessories: [ { id, itemName, taxSlab, calculatedSalesPrice, discount, gstAmount, amount, schemeId, activestatus } ],
        //   totalDiscount, totalSchemeDiscount, totalAmount
        // }
        $rd = json_decode($request->rowData ?? '{}', true) ?? [];
    
        $f = fn($key, $default = 0) => isset($rd[$key]) ? floatval($rd[$key]) : $default;
        $i = fn($key) => isset($rd[$key]) && $rd[$key] ? intval($rd[$key]) : 0;
        $active = fn($key, $default = 1) => isset($rd[$key]) ? (int) $rd[$key] : $default; 

        // ⭐ CHANGED — ab rowData se aa raha hai, form checkbox se nahi
        $hasExWarranty32 = (($rd['exWarranty3_2_checkBox'] ?? 1) == 1);
    
        // Accessories array (already formatted by frontend)
        $accessoriesJson = json_encode($rd['accessories'] ?? []);
    
        $quotationNo = $this->generateQuotationNo($companyId);
    
        // ── Save lead ───────────────────────────────────────────────────
        $leadData->update([
            'fixQuotationNo'   => $quotationNo,
            'quotationNo'      => $quotationNo,
            'quotationData'    => \Carbon\Carbon::today()->toDateString(),
            'salesexecutiveId' => $request->salesexecutiveId,
    
            'changeVehicle'        => $request->changeVehicle       ?: 0,
            'followUpDate'         => $parseDate($request->followUpDate),
            'expectedPurchaseDate' => $parseDate($request->expectedPurchaseDate),
            'expectedDeliveryDate' => $parseDate($request->expectedDeliveryDate),
            'expectedDeliveryTime' => $parseTime($request->expectedDeliveryTime),
            'professionId'         => $request->professionId        ?: 0,
            'enquirytypeId'        => $request->enquirytypeId       ?: 0,
            'enquirysourceId'      => $request->enquirysourceId     ?: 0,
            'enquiryStatus'        => $request->enquiryStatus,
            'dmsEnquiryNo'         => $request->dmsEnquiryNo        ?? '',
            'dmsEnquiryDate'       => $parseDate($request->dmsEnquiryDate),
            'paymentType'          => $request->paymentType,
            'bookingDate'          => $parseDate($request->bookingDate),
            'customerRating'       => $request->customerRating,
            'otherModelInConsideration'  => $request->otherModelInConsideration,
            'competitormodelId'    => $request->competitormodelId  ?: 0,
            'salesManagerRemarks'  => $request->salesManagerRemarks,
            'dealerRemarks'        => $request->dealerRemarks,
    
            'existingCustomerModel'   => $request->existingCustomerModel   ?: '',
            'existingCustomerVariant' => $request->existingCustomerVariant ?: '',
            'existingVehicleYear'     => $request->existingVehicleYear     ?: '',
            'customerExpectedPrice'   => $request->customerExpectedPrice   ?: 0,
    
            'financeLedgerId'  => $request->financeLedgerId  ?: 0,
            'financeschemeId'  => $request->financeschemeId  ?: 0,
            'loanROI'          => $request->loanROI          ?: 0,
            'marginMoney'      => $request->marginMoney      ?: 0,
            'financeAmount'    => $request->financeAmount    ?: 0,
            'emiAmount'        => $request->emiAmount        ?: 0,
            'tenureInMonth'    => $request->tenureInMonth    ?: 0,
            'processingCharge' => $request->processingCharge ?: 0,
            'stampDuty'        => $request->stampDuty        ?: 0,
            'doCharge'         => $request->doCharge         ?: 0,
            'otherCharge'      => $request->otherCharge      ?: 0,
    
            'exWarranty3_2_checkBox' => $hasExWarranty32,
    
            // ── Basic values from frontend (originally from variant) ────
            'purchasePrice'          => $f('purchasePrice'),
            'purchasePriceTax'       => $f('purchasePriceTax'),
    
            'exShowroomPrice'        => $f('exShowroomPrice'),
            'exShowroomPriceTax'     => $f('exShowroomPriceTax'),
            'exShowroomSchemeId'     => $i('exShowroomPriceSchemeId'),
            'exShowroomDiscount'     => $f('exShowroomPriceDiscount'),
            'subsidy'                => $f('subsidy'),
            'exShowroomPriceAmount'  => $f('exShowroomPriceAmount'),  // (basic-disc)+gst
    
            'insurance'              => $f('insurance'),
            'insuranceSchemeId'      => $i('insuranceSchemeId'),
            'insuranceDiscount'      => $f('insuranceDiscount'),
            'insuranceAmount'        => $f('insuranceAmount'),
    
            'roadSideAssistance'            => $f('roadSideAssistance'),
            'roadSideAssistanceTax'         => $f('roadSideAssistanceTax'),
            'roadSideAssistanceSchemeId'    => $i('roadSideAssistanceSchemeId'),
            'roadSideAssistanceDiscount'    => $f('roadSideAssistanceDiscount'),
            'roadSideAssistanceAmount'      => $f('roadSideAssistanceAmount'),
    
            'RTORegistrationCharge'          => $f('RTORegistrationCharge'),
            'RTORegistrationChargeTax'       => $f('RTORegistrationChargeTax'),
            'RTORegistrationChargeSchemeId'  => $i('RTORegistrationChargeSchemeId'),
            'RTORegistrationChargeDiscount'  => $f('RTORegistrationChargeDiscount'),
            'RTORegistrationChargeAmount'    => $f('RTORegistrationChargeAmount'),

            'pdi'          => $f('pdi'),
            'pdiTax'       => $f('pdiTax'),
            'pdiSchemeId'  => $i('pdiSchemeId'),
            'pdiDiscount'  => $f('pdiDiscount'),
            'pdiAmount'    => $f('pdiAmount'),
    
            'exWarranty3_2'          => $f('exWarranty3_2'),
            'exWarranty3_2Tax'       => $f('exWarranty3_2Tax'),
            'exWarranty3_2SchemeId'  => $i('exWarranty3_2SchemeId'),
            'exWarranty3_2Discount'  => $f('exWarranty3_2Discount'),
            'exWarranty3_2Amount'    => $f('exWarranty3_2Amount'),
    
            'hypothecationCharge'          => $f('hypothecationCharge'),
            'hypothecationChargeSchemeId'  => $i('hypothecationChargeSchemeId'),
            'hypothecationChargeDiscount'  => $f('hypothecationChargeDiscount'),
            'hypothecationChargeAmount'    => $f('hypothecationChargeAmount'),
    
            'hsrpCharge'          => $f('hsrpCharge'),
            'hsrpChargeTax'       => $f('hsrpChargeTax'),
            'hsrpChargeSchemeId'  => $i('hsrpChargeSchemeId'),
            'hsrpChargeDiscount'  => $f('hsrpChargeDiscount'),
            'hsrpChargeAmount'    => $f('hsrpChargeAmount'),

            'insuranceActive'             => $active('insuranceActive'),
            'roadSideAssistanceActive'    => $active('roadSideAssistanceActive'),
            'RTORegistrationChargeActive' => $active('RTORegistrationChargeActive'),
            'pdiActive'                   => $active('pdiActive'),
            'hypothecationChargeActive'   => $active('hypothecationChargeActive'),
            'hsrpChargeActive'            => $active('hsrpChargeActive'),
    
            // ── Totals ──────────────────────────────────────────────────
            'accessoriesArray' => $accessoriesJson,
            'totalAmount'      => $f('totalAmount'),
    
            'leadStatus'      => $request->leadPriority,
            'createQuotation' => 1,
            'callResponse'    => 'New',
            
            'quotationCreatedBy'    => $companyId,
            'quotationCreatedType'  => 'Super Admin',
        ]);
    
        return response()->json(['success' => 'Quotation created successfully.']);
    }

    public function getLeadDetails($id)
    {
        $lead = Lead::find($id);

        return response()->json([
            'useraccountId' => $lead->useraccountId ?? null,
        ]);
    }

    public function getLeadData($id)
    {
        $companyId = Session::get('companyId');
        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $lead = Lead::leftJoin('models', 'lead.modelsId', '=', 'models.id')
        ->leftJoin('variant', 'lead.variantId', '=', 'variant.id')
        ->leftJoin('colour', 'lead.colourId', '=', 'colour.id')
        ->leftJoin('city', 'lead.cityId', '=', 'city.id')
        ->where('lead.id', $id)
        ->select(
            'lead.*',
            'models.modelName',
            'variant.variantName',
            'colour.colourName',
            'city.cityName',
        )
        ->first();

        // Variant data
        $variantData = Variant::where('id', $lead->variantId)
            ->where('companyId', $lead->companyId)
            ->where('delete', 0)
            ->first();

        $breakdown = [];
        $quotationAmount = 0;
        $totalTaxableValue = 0;
        $totalGstAmount = 0;
        $totalCgstAmount = 0;
        $totalSgstAmount = 0;

        if ($variantData) {

            $variantdetailsArray = DB::table('variantdetails')
                ->leftJoin('sparepartitem', 'variantdetails.sparepartitemId', '=', 'sparepartitem.id')
                ->where('variantdetails.variantId', $variantData->id)
                ->where('variantdetails.delete', 0)
                ->where('sparepartitem.delete', 0)
                ->select(
                    'sparepartitem.id', 'sparepartitem.itemName', 'sparepartitem.HSNCode', 'sparepartitem.taxSlab',
                    'sparepartitem.purchesePrice', 'sparepartitem.salesPrice', 'sparepartitem.calculatedSalesPrice'
                )->get();

            // ── SUBSIDY LOGIC ────────────────────────────────
            $subsidy = floatval($variantData->subsidy ?? 0);

            // Pehle full basic par GST, fir subsidy minus (GST-included total se)
            $exShowroomFull      = floatval($variantData->exShowroomPrice);
            $exShowroomTaxAmount = ($exShowroomFull * $variantData->exShowroomPriceTax / 100);

            $exShowroomPriceAmount = max(($exShowroomFull + $exShowroomTaxAmount) - $subsidy, 0);

            $totalTaxableValue += $exShowroomFull;

            $totalGstAmount  += $exShowroomTaxAmount;
            $totalCgstAmount += ($exShowroomTaxAmount / 2);
            $totalSgstAmount += ($exShowroomTaxAmount / 2);

            $roadSideAssistanceAmount =
                $variantData->roadSideAssistance +
                ($variantData->roadSideAssistance * $variantData->roadSideAssistanceTax / 100);
            
            $roadSideAssistanceTaxAmount =
                ($variantData->roadSideAssistance * $variantData->roadSideAssistanceTax / 100);
            $totalTaxableValue += $variantData->roadSideAssistance;
            $totalGstAmount += $roadSideAssistanceTaxAmount;
            $totalCgstAmount += ($roadSideAssistanceTaxAmount / 2);
            $totalSgstAmount += ($roadSideAssistanceTaxAmount / 2);

            $RTORegistrationChargeAmount =
                $variantData->RTORegistrationCharge +
                ($variantData->RTORegistrationCharge * $variantData->RTORegistrationChargeTax / 100);

            $RTORegistrationChargeTaxAmount =
                ($variantData->RTORegistrationCharge * $variantData->RTORegistrationChargeTax / 100);
            $totalTaxableValue += $variantData->RTORegistrationCharge;
            $totalGstAmount += $RTORegistrationChargeTaxAmount;
            $totalCgstAmount += ($RTORegistrationChargeTaxAmount / 2);
            $totalSgstAmount += ($RTORegistrationChargeTaxAmount / 2);

            $pdiAmount =
                $variantData->pdi +
                ($variantData->pdi * $variantData->pdiTax / 100);

            $pdiTaxAmount =
                ($variantData->pdi * $variantData->pdiTax / 100);
            $totalTaxableValue += $variantData->pdi;
            $totalGstAmount += $pdiTaxAmount;
            $totalCgstAmount += ($pdiTaxAmount / 2);
            $totalSgstAmount += ($pdiTaxAmount / 2);

            $hsrpChargeAmount =
                $variantData->hsrpCharge +
                ($variantData->hsrpCharge * $variantData->hsrpChargeTax / 100);

            $hsrpChargeTaxAmount =
                ($variantData->hsrpCharge * $variantData->hsrpChargeTax / 100);
            $totalTaxableValue += $variantData->hsrpCharge;
            $totalGstAmount += $hsrpChargeTaxAmount;
            $totalCgstAmount += ($hsrpChargeTaxAmount / 2);
            $totalSgstAmount += ($hsrpChargeTaxAmount / 2);

            $exWarranty3_2Amount =
                $variantData->exWarranty3_2 +
                ($variantData->exWarranty3_2 * $variantData->exWarranty3_2Tax / 100);

            $exWarrantyTaxAmount =
                ($variantData->exWarranty3_2 * $variantData->exWarranty3_2Tax / 100);
            $totalTaxableValue += $variantData->exWarranty3_2;
            $totalGstAmount += $exWarrantyTaxAmount;
            $totalCgstAmount += ($exWarrantyTaxAmount / 2);
            $totalSgstAmount += ($exWarrantyTaxAmount / 2);

            $quotationAmount =
                $exShowroomPriceAmount +
                $variantData->insurance +
                $roadSideAssistanceAmount +
                $RTORegistrationChargeAmount +
                $pdiAmount +
                $exWarranty3_2Amount +
                $variantData->hypothecationCharge +
                $hsrpChargeAmount;

            $breakdown = [
                [
                    'key'              => 'exShowroomPrice',
                    'name'             => 'Ex Showroom Price',
                    'type'             => 'main',
                    'hsnCode'          => '',
                    'basic'            => floatval($variantData->exShowroomPrice), // original
                    'subsidy'          => $subsidy,                                // NEW
                    'tax'              => floatval($variantData->exShowroomPriceTax),
                    // pass purchasePrice alongside so frontend can send it back
                    'purchasePrice'    => floatval($variantData->purchasePrice),
                    'purchasePriceTax' => floatval($variantData->purchasePriceTax),
                ],
                [
                    'key'     => 'insurance',
                    'name'    => 'Insurance',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->insurance),
                    'tax'     => 0,
                ],
                [
                    'key'     => 'roadSideAssistance',
                    'name'    => 'Road Side Assistance',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->roadSideAssistance),
                    'tax'     => floatval($variantData->roadSideAssistanceTax),
                ],
                [
                    'key'     => 'RTORegistrationCharge',
                    'name'    => 'RTO Registration Charge',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->RTORegistrationCharge),
                    'tax'     => floatval($variantData->RTORegistrationChargeTax),
                ],
                [
                    'key'     => 'pdi',
                    'name'    => 'PDI',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->pdi),
                    'tax'     => floatval($variantData->pdiTax),
                ],
                [
                    'key'     => 'exWarranty3_2',
                    'name'    => 'Ex-Warranty (3+2)',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->exWarranty3_2),
                    'tax'     => floatval($variantData->exWarranty3_2Tax),
                ],
                [
                    'key'     => 'hypothecationCharge',
                    'name'    => 'Hypothecation Charge',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->hypothecationCharge),
                    'tax'     => 0,
                ],
                [
                    'key'     => 'hsrpCharge',
                    'name'    => 'HSRP Charge',
                    'type'    => 'main',
                    'hsnCode' => '',
                    'basic'   => floatval($variantData->hsrpCharge),
                    'tax'     => floatval($variantData->hsrpChargeTax),
                ],
            ];

            foreach ($variantdetailsArray as $acc) {
                $activestatus = ($usercompany->quotationSetting === 'Yes') ? 1 : 0;
                $breakdown[] = [
                    'key'                 => 'accessory_' . $acc->id,
                    'name'                => $acc->itemName,
                    'type'                => 'accessory',
                    'hsnCode'             => $acc->HSNCode ?? '',
                    'basic'               => floatval($acc->salesPrice),
                    'tax'                 => floatval($acc->taxSlab),
                    'accessoryId'         => $acc->id,
                    'calculatedSalesPrice'=> floatval($acc->calculatedSalesPrice),
                    'purchesePrice'       => floatval($acc->purchesePrice),
                    'activestatus'        => $activestatus,
                ];
            }
        }

        // Raw quotationAmount (sum of all rows, no discount, ex-warranty included)
        $quotationAmount = 0;

        foreach ($breakdown as $row) {
            if ($row['type'] === 'accessory' && ($row['activestatus'] ?? 0) == 0) continue;

            $tax = $row['tax'];

            if (($row['key'] ?? null) === 'exShowroomPrice') {
                $subsidyAmt = $row['subsidy'] ?? 0;

                $basic  = $row['basic'];
                $rowAmt = $basic + ($basic * $tax / 100);
                $quotationAmount += max($rowAmt - $subsidyAmt, 0);
            } else {
                $basic = $row['basic'];
                $quotationAmount += $basic + ($basic * $tax / 100);
            }
        }
        
        return response()->json([
            'data'              => $lead,   // includes modelsId, variantId, colourId etc.
            'breakdown'         => $breakdown,
            'quotationAmount'   => $quotationAmount,
            'subsidy'           => $subsidy ?? 0,
            'exWarranty3_2Amount' => floatval($variantData->exWarranty3_2)
                                    + (floatval($variantData->exWarranty3_2) * floatval($variantData->exWarranty3_2Tax) / 100),
        ]);
    }

    public function getQuotationData($id)
    {
        $companyId = Session::get('companyId');

        $leadData = Lead::from('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('city as ct', 'l.cityId', '=', 'ct.id')
            ->where('l.id', $id)
            ->select([
                'l.*',
                'm.modelName',
                'v.variantName',
                'v.brochure',
                'c.colourName',
                'ct.cityName',
            ])
            ->first();

        $purchasedetailsList = PurchaseDetail::leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->where('purchasedetails.companyId', $companyId)
            ->where('purchasedetails.branchId', 0)
            ->where('purchasedetails.delete', 0)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.stockActive', 1)
            ->where('purchasedetails.isBooked', 0)
            ->where('vehicleitem.colourId', $leadData->colourId)
            ->get([
                'purchasedetails.id', 
                'purchasedetails.chassisNo', 
                'purchasedetails.batteryNo',
                'purchasedetails.keyNo', 
                'purchasedetails.motorNo',
                'purchasedetails.chargerNo',
                'purchasedetails.inWardDate'
            ]);

        return response()->json([
            'data' => $leadData,
            'purchasedetailsList' => $purchasedetailsList
        ]);
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $leadData = Lead::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('modelName')
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        return view('pages.edit_lead', compact('leadData','modelsList','usercompany'));
    }

    // update lead
    public function update(Request $request)
    {
        $leadId    = $request->leadId;
        $companyId = Session::get('companyId');
    
        $leadData = Lead::where('id', $leadId)
                        ->where('companyId', $companyId)
                        ->where('delete', false)
                        ->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);
    
        // ── Lead History save (purani entry preserve karo) ─────────────────
        $leadHistoryCount = Leadhistory::where('leadId', $leadId)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->count();
    
        $newQuotationNo = $leadData['fixQuotationNo'] . '/R' . ($leadHistoryCount + 1);
    
        Leadhistory::create([
            'companyId'              => $companyId,
            'leadId'                 => $leadData['id'],
            'quotationNo'            => $leadData['quotationNo'],
            'quotationData'          => $leadData['quotationData'],
            'modelsId'               => $leadData['modelsId'],
            'variantId'              => $leadData['variantId'],
            'colourId'               => $leadData['colourId'],
            'exWarranty3_2_checkBox' => $leadData['exWarranty3_2_checkBox'],
    
            'exShowroomPrice'             => $leadData['exShowroomPrice'],
            'exShowroomPriceTax'          => $leadData['exShowroomPriceTax'],
            'exShowroomSchemeId'          => $leadData['exShowroomSchemeId'],
            'exShowroomDiscount'          => $leadData['exShowroomDiscount'],
            'subsidy'                     => $leadData['subsidy'],
            'exShowroomPriceAmount'       => $leadData['exShowroomPriceAmount'],
            'insurance'                   => $leadData['insurance'],
            'insuranceSchemeId'                   => $leadData['insuranceSchemeId'],
            'insuranceDiscount'                   => $leadData['insuranceDiscount'],
            'insuranceAmount'                   => $leadData['insuranceAmount'],
            'roadSideAssistance'          => $leadData['roadSideAssistance'],
            'roadSideAssistanceTax'       => $leadData['roadSideAssistanceTax'],
            'roadSideAssistanceSchemeId'       => $leadData['roadSideAssistanceSchemeId'],
            'roadSideAssistanceDiscount'       => $leadData['roadSideAssistanceDiscount'],
            'roadSideAssistanceAmount'    => $leadData['roadSideAssistanceAmount'],
            'RTORegistrationCharge'       => $leadData['RTORegistrationCharge'],
            'RTORegistrationChargeTax'    => $leadData['RTORegistrationChargeTax'],
            'RTORegistrationChargeSchemeId'    => $leadData['RTORegistrationChargeSchemeId'],
            'RTORegistrationChargeDiscount'    => $leadData['RTORegistrationChargeDiscount'],
            'RTORegistrationChargeAmount' => $leadData['RTORegistrationChargeAmount'],
            'pdi'       => $leadData['pdi'],
            'pdiTax'    => $leadData['pdiTax'],
            'pdiSchemeId'    => $leadData['pdiSchemeId'],
            'pdiDiscount'    => $leadData['pdiDiscount'],
            'pdiAmount' => $leadData['pdiAmount'],
            'exWarranty3_2'               => $leadData['exWarranty3_2'],
            'exWarranty3_2Tax'            => $leadData['exWarranty3_2Tax'],
            'exWarranty3_2SchemeId'            => $leadData['exWarranty3_2SchemeId'],
            'exWarranty3_2Discount'            => $leadData['exWarranty3_2Discount'],
            'exWarranty3_2Amount'         => $leadData['exWarranty3_2Amount'],
            'hypothecationCharge'         => $leadData['hypothecationCharge'],
            'hypothecationChargeSchemeId'         => $leadData['hypothecationChargeSchemeId'],
            'hypothecationChargeDiscount'         => $leadData['hypothecationChargeDiscount'],
            'hypothecationChargeAmount'         => $leadData['hypothecationChargeAmount'],
            'hsrpCharge'                  => $leadData['hsrpCharge'],
            'hsrpChargeTax'                  => $leadData['hsrpChargeTax'],
            'hsrpChargeSchemeId'                  => $leadData['hsrpChargeSchemeId'],
            'hsrpChargeDiscount'                  => $leadData['hsrpChargeDiscount'],
            'hsrpChargeAmount'                  => $leadData['hsrpChargeAmount'],

            'insuranceActive'             => $leadData['insuranceActive']             ?? 1,
            'roadSideAssistanceActive'    => $leadData['roadSideAssistanceActive']    ?? 1,
            'RTORegistrationChargeActive' => $leadData['RTORegistrationChargeActive'] ?? 1,
            'pdiActive'                   => $leadData['pdiActive'] ?? 1,
            'hypothecationChargeActive'   => $leadData['hypothecationChargeActive']   ?? 1,
            'hsrpChargeActive'            => $leadData['hsrpChargeActive']            ?? 1,

            'discount'                    => $leadData['discount'],
            'schemeDiscount'              => $leadData['schemeDiscount'],
            'schemeId'                    => $leadData['schemeId'],
            'accessoriesArray'            => $leadData['accessoriesArray'],
            'totalAmount'                 => $leadData['totalAmount'],
    
            'createdBy'   => $companyId,
            'createdType' => 'Super Admin',
            'callResponse'=> 'New',
        ]);
    
        // ── rowData JSON parse karo (frontend se aata hai — quotationStore jaisa) ──
        $rd = json_decode($request->rowData ?? '{}', true) ?? [];
    
        $f = fn($key, $default = 0) => isset($rd[$key]) ? floatval($rd[$key]) : $default;
        $i = fn($key) => isset($rd[$key]) && $rd[$key] ? intval($rd[$key]) : 0;
        $active = fn($key, $default = 1) => isset($rd[$key]) ? (int) $rd[$key] : $default;   // ⭐ NEW
    
        $hasExWarranty32 = ($rd['exWarranty3_2_checkBox'] ?? 0) == 1;
    
        // Accessories array (frontend ne already format karke bheja hai)
        $accessoriesJson = json_encode($rd['accessories'] ?? []);
    
        // ── Lead update karo ────────────────────────────────────────────────
        $leadData->update([
            'quotationNo'   => $newQuotationNo,
            'quotationData' => Carbon::today()->toDateString(),
            'modelsId'      => $request->modelsId,
            'variantId'     => $request->variantId,
            'colourId'      => $request->colourId,
    
            'exWarranty3_2_checkBox' => $hasExWarranty32,
    
            // ── Basic prices (frontend ne edited values bheji hain) ────────
            'purchasePrice'    => $f('purchasePrice'),
            'purchasePriceTax' => $f('purchasePriceTax'),
    
            // Ex Showroom (readonly — variant ka original value)
            'exShowroomPrice'       => $f('exShowroomPrice'),
            'exShowroomPriceTax'    => $f('exShowroomPriceTax'),
            'exShowroomSchemeId'    => $i('exShowroomPriceSchemeId'),
            'exShowroomDiscount'    => $f('exShowroomPriceDiscount'),
            'subsidy'               => $f('subsidy'), 
            'exShowroomPriceAmount' => $f('exShowroomPriceAmount'),
    
            // Insurance (editable basic price)
            'insurance'         => $f('insurance'),
            'insuranceSchemeId' => $i('insuranceSchemeId'),
            'insuranceDiscount' => $f('insuranceDiscount'),
            'insuranceAmount'   => $f('insuranceAmount'),
    
            // Road Side Assistance (editable basic price)
            'roadSideAssistance'         => $f('roadSideAssistance'),
            'roadSideAssistanceTax'      => $f('roadSideAssistanceTax'),
            'roadSideAssistanceSchemeId' => $i('roadSideAssistanceSchemeId'),
            'roadSideAssistanceDiscount' => $f('roadSideAssistanceDiscount'),
            'roadSideAssistanceAmount'   => $f('roadSideAssistanceAmount'),
    
            // RTO Registration Charge (editable basic price)
            'RTORegistrationCharge'         => $f('RTORegistrationCharge'),
            'RTORegistrationChargeTax'      => $f('RTORegistrationChargeTax'),
            'RTORegistrationChargeSchemeId' => $i('RTORegistrationChargeSchemeId'),
            'RTORegistrationChargeDiscount' => $f('RTORegistrationChargeDiscount'),
            'RTORegistrationChargeAmount'   => $f('RTORegistrationChargeAmount'),

            // PDI (editable basic price)
            'pdi'         => $f('pdi'),
            'pdiTax'      => $f('pdiTax'),
            'pdiSchemeId' => $i('pdiSchemeId'),
            'pdiDiscount' => $f('pdiDiscount'),
            'pdiAmount'   => $f('pdiAmount'),
    
            // Ex-Warranty (editable basic price)
            'exWarranty3_2'         => $f('exWarranty3_2'),
            'exWarranty3_2Tax'      => $f('exWarranty3_2Tax'),
            'exWarranty3_2SchemeId' => $i('exWarranty3_2SchemeId'),
            'exWarranty3_2Discount' => $f('exWarranty3_2Discount'),
            'exWarranty3_2Amount'   => $f('exWarranty3_2Amount'),
    
            // Hypothecation Charge (editable basic price)
            'hypothecationCharge'         => $f('hypothecationCharge'),
            'hypothecationChargeSchemeId' => $i('hypothecationChargeSchemeId'),
            'hypothecationChargeDiscount' => $f('hypothecationChargeDiscount'),
            'hypothecationChargeAmount'   => $f('hypothecationChargeAmount'),
    
            // HSRP Charge (editable basic price)
            'hsrpCharge'         => $f('hsrpCharge'),
            'hsrpChargeTax'      => $f('hsrpChargeTax'),
            'hsrpChargeSchemeId' => $i('hsrpChargeSchemeId'),
            'hsrpChargeDiscount' => $f('hsrpChargeDiscount'),
            'hsrpChargeAmount'   => $f('hsrpChargeAmount'),

            'insuranceActive'             => $active('insuranceActive'),
            'roadSideAssistanceActive'    => $active('roadSideAssistanceActive'),
            'RTORegistrationChargeActive' => $active('RTORegistrationChargeActive'),
            'pdiActive'                   => $active('pdiActive'),
            'hypothecationChargeActive'   => $active('hypothecationChargeActive'),
            'hsrpChargeActive'            => $active('hsrpChargeActive'),
    
            // ── Totals ──────────────────────────────────────────────────────
            'accessoriesArray' => $accessoriesJson,
            'totalAmount'      => $f('totalAmount'),
    
        ]);
    
        return response()->json(['success' => 'Lead updated successfully.']);
    }

    public function oldQuoteView()
    {
        return view('pages.old_quote');
    }

    public function oldQuoteHistoryView($encryptedId)
    {

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');

        // 1. LEAD HISTORY DATA
        $leadhistory = Leadhistory::leftJoin('models', 'models.id', '=', 'leadhistory.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'leadhistory.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'leadhistory.colourId')
            ->where('leadhistory.leadId', $id)
            ->where('leadhistory.companyId', $companyId)
            ->where('leadhistory.delete', false)
            ->select(
                'leadhistory.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName'
            )
            ->get();

        // 2. CURRENT LEAD DATA
        $lead = Lead::leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->where('lead.id', $id)
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->select(
                'lead.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName'
            )
            ->first();

        $finalData = collect();

        // 4. ADD HISTORY RECORDS
        foreach ($leadhistory as $row) {
            try {
                $row->encId = Crypt::encryptString((string)$row->id);
            } catch (\Exception $e) {
                $row->encId = (string)$row->id;
            }

            $row->type = "leadhistory";

            $finalData->push($row);
        }

        // 3. ADD CURRENT LEAD (TOP ROW)
        if ($lead) {
            try {
                $lead->encId = Crypt::encryptString((string)$lead->id);
            } catch (\Exception $e) {
                $lead->encId = (string)$lead->id;
            }

            $lead->type = "lead"; // identify current record

            $finalData->push($lead);
        }

        return view('pages.old_quote_history', [
            'leadhistory' => $finalData
        ]);
    }

    public function oldQuoteData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // ⭐ MAIN TABLE = leadhistory
        $base = DB::table('lead as l')
            // ⭐ SUBQUERY to count total history rows for same leadId
            ->leftJoin(DB::raw("
                (SELECT leadId, COUNT(*) AS historyCount
                FROM leadhistory
                WHERE `delete` = 0
                GROUP BY leadId) AS hcount
            "), 'hcount.leadId', '=', 'l.id')

            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->where('historyCount', '!=', 0)

            ->select([
                'l.id',
                'l.customerName',
                'l.mobileNo',
                DB::raw("IFNULL(hcount.historyCount, 0) AS historyCount")
            ]);

        // COUNT BEFORE SEARCH
        $total = (int) $base->count();

        // SEARCH FILTER
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.customerName', 'LIKE', "%{$search}%");
            });
        }

        // COUNT AFTER SEARCH
        $filtered = (int) $base->count();

        // SORTING
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0 => 'l.id',
            1 => 'l.mobileNo',
            2 => 'l.customerName',
            3 => 'historyCount',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'lh.id';

        // FETCH RECORDS
        $rows = $base->orderBy($orderBy, $orderDir)
            ->offset($start)
            ->limit($length)
            ->get();

        // FORMAT RESPONSE
        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                "id"              => $r->id,
                'encrypted_id'    => $enc,
                "mobileNo"        => $r->mobileNo,
                "customerName"     => $r->customerName,
                "historyCount"    => $r->historyCount   // ⭐ NEW
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    public function downloadPdf($encId, $type)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        // ---------------------------
        // USE TYPE TO CHOOSE TABLE
        // ---------------------------
        if ($type == "leadhistory") {

            $lead = DB::table('leadhistory')
                ->leftJoin('lead', 'lead.id', '=', 'leadhistory.leadId')
                ->leftJoin('models', 'models.id', '=', 'leadhistory.modelsId')
                ->leftJoin('variant', 'variant.id', '=', 'leadhistory.variantId')
                ->leftJoin('colour', 'colour.id', '=', 'leadhistory.colourId')
                ->leftJoin('city', 'city.id', '=', 'lead.cityId')
                ->leftJoin('enquirytype', 'enquirytype.id', '=', 'lead.enquirytypeId')
                ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
                ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
                ->leftJoin('employee', 'employee.id', '=', 'lead.salesexecutiveId')
                ->leftJoin('role', 'role.id', '=', 'employee.roleId')
                ->leftJoin('financescheme', 'financescheme.id', '=', 'lead.financeschemeId')
                ->select(
                    'leadhistory.*',
                    'lead.customerName',
                    'lead.mobileNo',
                    'lead.dmsEnquiryNo',
                    'lead.dmsEnquiryDate',
                    'lead.useraccountId',
                    'lead.changeVehicle',
                    'lead.existingCustomerModel',
                    'lead.existingCustomerVariant',
                    'lead.existingVehicleYear',
                    'lead.customerExpectedPrice',
                    'lead.paymentType',
                    'lead.loanROI',
                    'lead.marginMoney',
                    'lead.emiAmount',
                    'lead.tenureInMonth',
                    'lead.financeAmount',
                    'lead.emiAmount',
                    'lead.tenureInMonth',
                    'lead.processingCharge',
                    'lead.stampDuty',
                    'lead.doCharge',
                    'lead.otherCharge',
                    'lead.quotationBranchId',
                    'models.modelName',
                    'variant.variantName',
                    'colour.colourName',
                    'enquirytype.type as enquiryType',
                    'enquirysource.source',
                    'profession.professionName',
                    'city.cityName',
                    'employee.name as employeeName',
                    'role.roleName',
                    'financescheme.schemeName',
                )
                ->where('leadhistory.id', $id)
                ->first();
        } 
        else if ($type == "lead") {

            $lead = DB::table('lead')
                ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
                ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
                ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
                ->leftJoin('city', 'city.id', '=', 'lead.cityId')
                ->leftJoin('enquirytype', 'enquirytype.id', '=', 'lead.enquirytypeId')
                ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
                ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
                ->leftJoin('employee', 'employee.id', '=', 'lead.salesexecutiveId')
                ->leftJoin('role', 'role.id', '=', 'employee.roleId')
                ->leftJoin('financescheme', 'financescheme.id', '=', 'lead.financeschemeId')
                ->select(
                    'lead.*',
                    'models.modelName',
                    'variant.variantName',
                    'colour.colourName',
                    'enquirytype.type as enquiryType',
                    'enquirysource.source',
                    'profession.professionName',
                    'city.cityName',
                    'employee.name as employeeName',
                    'role.roleName',
                    'financescheme.schemeName',
                )
                ->where('lead.id', $id)
                ->first();
        } 
        else {
            abort(404, "Invalid Type.");
        }

        if (!$lead) {
            abort(404, "Record not found");
        }

        // company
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
            ->where('branch.id', $lead->quotationBranchId)
            ->select(
                'branch.*',
                'state.stateName',
                'city.cityName'
            )
            ->first();

        // $useraccount = Useraccount::leftJoin("state", 'state.id', '=', 'useraccount.stateId')
        //     ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
        //     ->leftJoin("city as district", 'district.id', '=', 'useraccount.districtId')
        //     ->leftJoin("city as taluka", 'taluka.id', '=', 'useraccount.districtId')
        //     ->where('companyId', $companyId)
        //     ->where('useraccount.id', $lead->useraccountId)
        //     ->select(
        //         'useraccount.*',
        //         'state.stateName',
        //         'district.cityName as districtName',
        //         'taluka.cityName as talukaName',
        //         'city.cityName'
        //     )
        //     ->first();

        $amountInWords = $this->numberToWordsIndian($lead->totalAmount);

       $pdf = Pdf::loadView('pages.quotation_pdf', [
            'lead' => $lead,
            'userCompany' => $userCompany,
            'branch' => $branch,
            // 'useraccount' => $useraccount,
            'amountInWords' => $amountInWords,
        ])->setPaper('a4');

        if (request()->has('send') && request('send') == 'whatsapp') {

            // ✅ Ensure folder exists
            $folderPath = public_path('pdf');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }

            // ✅ Save PDF
            $fileName = 'quotation_' . time() . '.pdf';
            $path = $folderPath . '/' . $fileName;
            $pdf->save($path);

            // ✅ Generate URL
            $url = url('pdf/' . $fileName);

            return redirect()->away(
                "https://wa.me/?text=" . urlencode("Download your quotation: " . $url)
            );
        }

        return $pdf->stream("quotation.pdf");
    }

    public function sendQuotationWhatsapp($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid quotation ID.'
            ], 404);
        }

        $companyId = Session::get('companyId');

        // ---------------------------------------
        // GET LEAD / QUOTATION DATA
        // ---------------------------------------
        $lead = DB::table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('city', 'city.id', '=', 'lead.cityId')
            ->leftJoin('enquirytype', 'enquirytype.id', '=', 'lead.enquirytypeId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin('employee', 'employee.id', '=', 'lead.salesexecutiveId')
            ->leftJoin('role', 'role.id', '=', 'employee.roleId')
            ->leftJoin('financescheme', 'financescheme.id', '=', 'lead.financeschemeId')
            ->select(
                'lead.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'enquirytype.type as enquiryType',
                'enquirysource.source',
                'city.cityName',
                'employee.name as employeeName',
                'role.roleName',
                'financescheme.schemeName'
            )
            ->where('lead.id', $id)
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->first();

        if (!$lead) {
            return response()->json([
                'success' => false,
                'message' => 'Quotation not found.'
            ], 404);
        }

        // ---------------------------------------
        // CUSTOMER MOBILE NUMBER
        // ---------------------------------------
        $phone = preg_replace('/\D/', '', $lead->mobileNo ?? '');

        if (strlen($phone) == 10) {
            $phone = '91' . $phone;
        }

        if (strlen($phone) < 12) {
            return response()->json([
                'success' => false,
                'message' => 'Customer mobile number is invalid.'
            ], 422);
        }

        // ---------------------------------------
        // COMPANY DATA
        // ---------------------------------------
        $userCompany = UserCompany::leftJoin(
                "state",
                'state.id',
                '=',
                'usercompany.stateId'
            )
            ->leftJoin(
                "city",
                'city.id',
                '=',
                'usercompany.cityId'
            )
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'city.cityName'
            )
            ->first();

        // ---------------------------------------
        // BRANCH DATA
        // ---------------------------------------
        $branch = Branch::leftJoin(
                "state",
                'state.id',
                '=',
                'branch.stateId'
            )
            ->leftJoin(
                "city",
                'city.id',
                '=',
                'branch.cityId'
            )
            ->where('branch.companyId', $companyId)
            ->where('branch.id', $lead->quotationBranchId)
            ->select(
                'branch.*',
                'state.stateName',
                'city.cityName'
            )
            ->first();

        // ---------------------------------------
        // GENERATE PDF
        // ---------------------------------------
        $amountInWords = $this->numberToWordsIndian($lead->totalAmount);

        $pdf = Pdf::loadView('pages.quotation_pdf', [
            'lead' => $lead,
            'userCompany' => $userCompany,
            'branch' => $branch,
            'amountInWords' => $amountInWords,
        ])->setPaper('a4');

        // ---------------------------------------
        // SAVE PDF
        // ---------------------------------------
        $folderPath = public_path('pdf');

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $fileName = 'quotation_' . $lead->quotationNo . '_' . time() . '.pdf';

        // Remove unsafe characters from filename
        $fileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $fileName);

        $path = $folderPath . '/' . $fileName;

        $pdf->save($path);

        // ---------------------------------------
        // PUBLIC PDF URL
        // ---------------------------------------
        $pdfUrl = url('pdf/' . $fileName);

        // ---------------------------------------
        // BHASH WHATSAPP API
        // ---------------------------------------
        try {

            $response = Http::timeout(30)->get(
                'http://bhashsms.com/api/sendmsgutil.php',
                [
                    'user'     => config('services.bhashsms.user'),
                    'pass'     => config('services.bhashsms.pass'),
                    'sender'   => config('services.bhashsms.sender'),
                    'phone'    => $phone,
                    'text'     => 'bhash_utility24',
                    'priority' => 'wa',
                    'stype'    => 'normal',
                    'htype'    => 'document',
                    'url'      => $pdfUrl,
                ]
            );

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'WhatsApp API connection failed.',
                'error' => $e->getMessage(),
            ], 500);
        }

        // ---------------------------------------
        // BHASH RESPONSE
        // ---------------------------------------
        $bhashResponse = trim($response->body());

        if (!$response->successful()) {

            return response()->json([
                'success' => false,
                'message' => 'Bhash API request failed.',
                'response' => $bhashResponse,
            ], 500);
        }

        // Bhash documentation says success response contains message id
        if (str_contains(strtolower($bhashResponse), 'error')) {

            return response()->json([
                'success' => false,
                'message' => 'WhatsApp message was not sent.',
                'response' => $bhashResponse,
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Quotation sent successfully on WhatsApp.',
            'phone' => $phone,
            'quotationNo' => $lead->quotationNo,
            'response' => $bhashResponse,
        ]);
    }

    public function TestDriveSave(Request $request){
        $companyId = Session::get('companyId');

        $id = $request->encrypted_id;

        try {
            $leadId = (int) Crypt::decryptString($id);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $parseTime = function($time) {
            if (empty($time)) return null;
            return \Carbon\Carbon::createFromFormat('g:i A', $time)->format('H:i:s');
        };

         Testdrive::create([
            'companyId' => $companyId,
            'leadId' => $leadId,
            'modelsId' => $request->testDriveModelsId,
            'variantId' => $request->testDriveVariantId,
            'colourId' => $request->testDriveColourId,

            'testDriveDate' => $parseDate($request->testDriveDate),
            'testDriveFromTime' => $parseTime($request->testDriveFromTime),
            'testDriveToTime' => $parseTime($request->testDriveToTime),
            'testDriveDuration' => $request->testDriveDuration ?: 0,
            'vehicleSpeedometerRunning' => $request->vehicleSpeedometerRunning ?: 0,
            'licenceNo' => $request->licenceNo,
            'testDriveFeedback' => $request->testDriveFeedback,
            'testDriveRemarks' => $request->testDriveRemarks,
            'testDrivePlace' => $request->testDrivePlace,

            'createdBy' => $companyId,
            'createdType' => 'Super Admin'
        ]);

        return response()->json(['success' => 'Test drive added successfully.']);
    }

    public function testDriveView()
    {
        return view('pages.test_drive');
    }

    public function testDriveChartReportData(Request $request)
    {
        $companyId = Session::get('companyId');

        $start = $request->startDate;
        $end   = $request->endDate;

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::table('testdrive as td')
            ->leftJoin('models as m', 'm.id', 'td.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('td.companyId', $companyId)
            ->where('td.delete', false)
            ->whereBetween('td.testDriveDate', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        // ----------------------------
        // B) MODEL ANALYSIS TABLE (Corrected)
        // ----------------------------
        $modelAnalysis = DB::table('testdrive as td')
            ->leftJoin('models as m', 'm.id', 'td.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(td.id) as totalTestDrive")
            )
            ->where('td.companyId', $companyId)
            ->where('td.delete', false)
            ->whereBetween('td.testDriveDate', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        return response()->json([
            'chart' => $chartData,
            'modelAnalysis' => $modelAnalysis,
        ]);
    }

    public function testDriveReportData(Request $request)
    {
        $companyId = Session::get('companyId');

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN QUERY — DIRECT FROM testdrive TABLE
        $baseQuery = DB::table('testdrive as td')
            ->join('models as m', function($q){
                $q->on('m.id', '=', 'td.modelsId')->where('m.delete', 0);
            })
            ->join('variant as v', function($q){
                $q->on('v.id', '=', 'td.variantId')->where('v.delete', 0);
            })
            ->join('colour as c', function($q){
                $q->on('c.id', '=', 'td.colourId')->where('c.delete', 0);
            })
            ->where('td.delete', 0)
            ->where('m.companyId', $companyId)
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COUNT(td.id) AS totalTestDrive")
            ])
            ->groupBy('m.modelName', 'v.variantName', 'c.colourName', 'c.id');

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        $data = $baseQuery->skip($start)->take($length)->get();

        // ADD ENCRYPTED ID
        foreach ($data as $row) {
            try {
                $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
            } catch (\Exception $e) {
                $row->encryptedColourId = $row->colourId;
            }
        }

        return response()->json([
            'draw' => $draw,
            'recordsFiltered' => $recordsFiltered,
            'recordsTotal' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function testDriveDetails($encryptedId){

        $companyId = Session::get('companyId');
        try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.test_drive_details', compact('colourId', 'variantId', 'modelsId'));
    }

    public function testDriveDetailsData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $modelsId  = $request->modelsId;
        $variantId = $request->variantId;
        $colourId  = $request->colourId;

        if (!$modelsId || !$variantId || !$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // BASE QUERY
        $baseQuery = DB::table('testdrive')
            ->leftJoin('lead', 'lead.id', '=', 'testdrive.leadId')
            ->leftJoin('models', 'models.id', '=', 'testdrive.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'testdrive.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'testdrive.colourId')
            ->leftJoin("city", 'city.id', '=', 'lead.cityId')
            // Conditional Join for Created By
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'testdrive.createdBy')
                    ->where('testdrive.createdType', 'Super Admin');
            })
            ->leftJoin("branch as b", function($join) {
                $join->on('b.id', '=', 'testdrive.createdBy')
                    ->whereIn('testdrive.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'testdrive.createdBy')
                    ->whereNotIn('testdrive.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->where('testdrive.companyId', $companyId)
            ->where('testdrive.delete', 0)
            ->where('testdrive.modelsId', $modelsId)
            ->where('testdrive.variantId', $variantId)
            ->where('testdrive.colourId', $colourId)
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.customerName',
                'lead.mobileNo',
                'city.cityName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'testdrive.testDriveDuration',
                'testdrive.vehicleSpeedometerRunning',
                'testdrive.licenceNo',
                'testdrive.testDriveFeedback',
                'testdrive.testDriveRemarks',
                'testdrive.testDrivePlace',
                'testdrive.createdType',
                DB::raw("COALESCE(com.companyName, b.branchName, emp.name) as createdByName"),
                DB::raw("DATE_FORMAT(testdrive.testDriveDate, '%d-%m-%Y') as testDriveDate"),
                DB::raw("DATE_FORMAT(testdrive.testDriveFromTime, '%h:%i %p') as testDriveFromTime"),
                DB::raw("DATE_FORMAT(testdrive.testDriveToTime, '%h:%i %p') as testDriveToTime"),
                // Conditional Status Logic
                DB::raw("
                    CASE 
                        WHEN lead.leadStatus IN ('Hot', 'Warm', 'Cold', 'Booked') 
                        THEN 'Pending'
                        ELSE lead.leadStatus
                    END as status
                "),
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('lead.customerName', 'like', "%$search%")
                    ->orWhere('lead.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::table('testdrive')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function cancelLead(Request $request, $encrypted_id)
    {
        try {
            $id = (int) Crypt::decryptString($encrypted_id);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $lead = Lead::findOrFail($id);
        $lead->leadStatus = 'Lost';
        $lead->save();

        return response()->json(['success' => true, 'message' => 'Lead marked as Lost']);
    }

    public function bookingRefund(){
        $companyId = Session::get('companyId');

         $useraccount = Useraccount::where('companyId', $companyId)
        ->orderBy('accountName')
        ->where('delete', false)
        ->get(['id', 'accountName', 'mobileNo', 'currentBalance', 'currentDrOrCr']);


        return view('pages.booking_refund', compact('useraccount'));
    }

    public function bookingRefundData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('lead as l')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin("city", 'city.id', '=', 'ua.cityId')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            // SUBQUERY to count total history rows for same leadId
            ->leftJoin(DB::raw("
                (SELECT leadId, COUNT(*) AS historyCount
                FROM leadhistory
                WHERE `delete` = 0
                GROUP BY leadId) AS hcount
            "), 'hcount.leadId', '=', 'l.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'l.createdBy')
                    ->where('l.createdType', '=', 'company');
            })
            ->leftJoin("employee as e", function ($join) {
                $join->on('e.id', '=', 'l.createdBy')
                    ->where('l.createdType', '!=', 'company');
            })
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS receivedAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    AND voucherType IN ('CASH RECEIPT','BANK RECEIPT')
                    GROUP BY leadId
                ) AS p
            "), 'p.leadId', '=', 'l.id')
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS refundAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    AND voucherType IN ('CASH PAYMENT','BANK PAYMENT')
                    GROUP BY leadId
                ) AS refp
            "), 'refp.leadId', '=', 'l.id')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->where('l.leadStatus', 'Lost')
            ->whereRaw("(IFNULL(p.receivedAmount,0) - IFNULL(refp.refundAmount,0)) != 0")

            ->select([
                'l.id',
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                'l.quotationNo',
                'ua.accountName',
                'ua.mobileNo',
                'city.cityName',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.totalAmount',
                'b.invoiceAmount',
                DB::raw("IFNULL(hcount.historyCount, 0) AS historyCount"),
                DB::raw('COALESCE(com.companyName, e.name) as createdByName'),
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
               DB::raw("
                    (
                        (IFNULL(p.receivedAmount,0) - IFNULL(refp.refundAmount,0))
                    ) AS pendingAmount
                "),

                DB::raw("DATEDIFF(CURDATE(), l.date) AS dayCount"),
            ]);

        if ($search !== '') {
            $base->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // Sorting
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'asc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            0 => 'l.id',
            1 => 'quotationNo',
            2 => 'ua.accountName',
            3 => 'ua.mobileNo',
            4 => 'pendingAmount'
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        $data = $rows->map(function($r){

            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'date' => $r->date,
                'quotationNo' => $r->quotationNo,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo,
                'cityName' => $r->cityName,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'pendingAmount' => $r->pendingAmount,
                'dayCount' => $r->dayCount,
                'historyCount' => $r->historyCount,
                'createdByName' => $r->createdByName,
            ];
        });


        return response()->json([
            'draw' => $draw,
            'recordsFiltered' => $filtered,
            'recordsTotal' => $filtered,
            'data' => $data
        ]);
    }

    public function leadBookingReport(){
        $companyId = Session::get('companyId');
        
        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('modelName')
            ->get();

        return view('pages.lead_booking_report', compact('modelsList'));
    }

    public function leadBookingReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $modelsId  = $request->input('modelsId');
        $variantId = $request->input('variantId');
        $colourId  = $request->input('colourId');

        // FIRST PAYMENT SUBQUERY
        $firstPayment = DB::table('payment as p1')
            ->select('p1.*')
            ->whereRaw('p1.id = (
                SELECT MIN(p2.id)
                FROM payment as p2
                WHERE p2.leadId = p1.leadId
            )');

        $base = DB::table('lead as l')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin("city", 'city.id', '=', 'ua.cityId')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->joinSub($firstPayment, 'p', function ($join) {
                $join->on('p.leadId', '=', 'l.id');
            })
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->select([
                'l.id',
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'ua.accountName',
                'ua.mobileNo',
                'city.cityName',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.totalAmount',
                'b.invoiceAmount',
                'p.amount',
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        if ($modelsId) {
            $base->where('m.id', $modelsId);
        }
        if ($variantId) {
            $base->where('v.id', $variantId);
        }
        if ($colourId) {
            $base->where('c.id', $colourId);
        }

        if ($search !== '') {
            $base->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // Sorting
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'asc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            0 => 'l.id',
            1 => 'quotationNo',
            2 => 'ua.accountName',
            3 => 'ua.mobileNo',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        $data = $rows->map(function($r){

            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'date' => $r->date,
                'quotationNo' => $r->quotationNo,
                'dmsEnquiryNo' => $r->dmsEnquiryNo,
                'dmsEnquiryDate' => $r->dmsEnquiryDate,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo,
                'cityName' => $r->cityName,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'amount' => $r->amount,
            ];
        });


        return response()->json([
            'draw' => $draw,
            'recordsFiltered' => $filtered,
            'recordsTotal' => $filtered,
            'data' => $data
        ]);
    }

    public function sendBrochure($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        $row = DB::table('lead')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->where('lead.id', $id)
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->select('variant.brochure')
            ->first();

        if (!$row) {
            abort(404, "Record not found");
        }

        if (empty($row->brochure) || !file_exists(public_path('upload/brochures/' . $row->brochure))) {
            abort(404, "Brochure not uploaded");
        }

        // Public URL (spaces/special chars ke liye rawurlencode)
        $url = url('upload/brochures/' . rawurlencode($row->brochure));

        return redirect()->away(
            "https://wa.me/?text=" . urlencode("Download your brochure: " . $url)
        );
    }

    public function branchWiseLead()
    {
        return view('pages.branch_wise_lead');
    }

    public function branchWiseLeadData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName ?? 'Main Branch';

        // 1) Saari branches (Main branch pehle)
        $branches = DB::table('branch')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName')
            ->select('id', 'branchName')
            ->get();

        $allBranches = collect([(object) ['id' => 0, 'branchName' => $companyName]])
            ->merge($branches);

        // 2) Lead counts: branch + status wise
        $query = DB::table('lead as l')
            ->selectRaw("
                COALESCE(l.branchId, 0) AS branchKey,
                COALESCE(NULLIF(TRIM(l.leadStatus), ''), 'Other') AS statusName,
                COUNT(*) AS total
            ")
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0);

        // Optional date filter (d-m-Y)
        $from = $request->input('entryFrom');
        $to   = $request->input('entryTo');
        if ($from && $to) {
            try {
                $query->whereBetween('l.date', [
                    Carbon::createFromFormat('d-m-Y', $from)->startOfDay(),
                    Carbon::createFromFormat('d-m-Y', $to)->endOfDay(),
                ]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        $counts = $query->groupBy('branchKey', 'statusName')->get();

        // 3) Status columns
        $fixed    = ['Hot', 'Warm', 'Cold', 'Booked', 'Lost'];
        $extra    = $counts->pluck('statusName')->unique()->diff($fixed)->sort()->values()->all();
        $statuses = array_merge($fixed, $extra);

        // 4) Pivot
        $pivot = [];
        foreach ($counts as $c) {
            $pivot[$c->branchKey][$c->statusName] = (int) $c->total;
        }

        // 5) Rows + totals
        $rows       = [];
        $colTotals  = array_fill_keys($statuses, 0);
        $grandTotal = 0;

        foreach ($allBranches as $i => $b) {
            $statusCounts = [];
            $rowTotal     = 0;

            foreach ($statuses as $st) {
                $qty = $pivot[$b->id][$st] ?? 0;
                $statusCounts[$st] = $qty;
                $colTotals[$st]   += $qty;
                $rowTotal         += $qty;
            }

            $grandTotal += $rowTotal;

            $rows[] = [
                'srNo'       => $i + 1,
                'encBranchId'=> Crypt::encryptString((string) $b->id),   // NEW
                'branchName' => $b->branchName,
                'total'      => $rowTotal,
                'statuses'   => $statusCounts,
            ];
        }

        // NEW: har status ka encrypted naam (+ "All" total column ke liye)
        $encStatuses = ['__ALL__' => Crypt::encryptString('__ALL__')];
        foreach ($statuses as $st) {
            $encStatuses[$st] = Crypt::encryptString($st);
        }

        return response()->json([
            'statuses'   => $statuses,
            'encStatuses' => $encStatuses,
            'rows'       => $rows,
            'colTotals'  => $colTotals,
            'grandTotal' => $grandTotal,
        ]);
    }

    public function branchWiseLeadDetails(Request $request)
    {
        $companyId = Session::get('companyId');

        try {
            $branchId = (int) Crypt::decryptString($request->query('branch', ''));
            $status   = Crypt::decryptString($request->query('status', ''));
        } catch (\Exception $e) {
            abort(404);
        }

        if ($branchId === 0) {
            $userCompany = UserCompany::where('companyId', $companyId)->first();
            $branchName  = $userCompany->companyName ?? 'Main Branch';
        } else {
            $branchName = Branch::where('id', $branchId)
                ->where('companyId', $companyId)
                ->value('branchName');

            if (!$branchName) abort(404);
        }

        return view('pages.branch_wise_lead_details', [
            'branchName'  => $branchName,
            'statusLabel' => $status === '__ALL__' ? 'All' : $status,
            'encBranch'   => $request->query('branch'),
            'encStatus'   => $request->query('status'),
        ]);
    }

    public function branchWiseLeadDetailsData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        try {
            $branchId = (int) Crypt::decryptString($request->input('branch', ''));
            $status   = Crypt::decryptString($request->input('status', ''));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid parameters'], 422);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('city as ct', 'l.cityId', '=', 'ct.id')
            ->leftJoin('enquirysource as es', 'l.enquirysourceId', '=', 'es.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('employee as em', 'l.salesexecutiveId', '=', 'em.id')

            // ---- Booking (deleted booking ignore) ----
            ->leftJoin('booking as b', function ($join) {
                $join->on('b.leadId', '=', 'l.id')->where('b.delete', 0);
            })
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')

            // ---- Lead created by ----
            ->leftJoin('company as com', function ($join) {
                $join->on('com.id', '=', 'l.createdBy')->where('l.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'l.createdBy')->whereIn('l.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'l.createdBy')->whereNotIn('l.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })

            // ---- Quotation created by ----
            ->leftJoin('company as qcom', function ($join) {
                $join->on('qcom.id', '=', 'l.quotationCreatedBy')->where('l.quotationCreatedType', 'Super Admin');
            })
            ->leftJoin('branch as qbr', function ($join) {
                $join->on('qbr.id', '=', 'l.quotationCreatedBy')->whereIn('l.quotationCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as qemp', function ($join) {
                $join->on('qemp.id', '=', 'l.quotationCreatedBy')->whereNotIn('l.quotationCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })

            // ---- Booking created by ----
            ->leftJoin('company as bcom', function ($join) {
                $join->on('bcom.id', '=', 'b.createdBy')->where('b.createdType', 'Super Admin');
            })
            ->leftJoin('branch as bbr', function ($join) {
                $join->on('bbr.id', '=', 'b.createdBy')->whereIn('b.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as bemp', function ($join) {
                $join->on('bemp.id', '=', 'b.createdBy')->whereNotIn('b.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })

            // ---- Vehicle delivery created by ----
            ->leftJoin('company as dcom', function ($join) {
                $join->on('dcom.id', '=', 'b.vehicleDeliveryCreatedBy')->where('b.vehicleDeliveryCreatedType', 'Super Admin');
            })
            ->leftJoin('branch as dbr', function ($join) {
                $join->on('dbr.id', '=', 'b.vehicleDeliveryCreatedBy')->whereIn('b.vehicleDeliveryCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as demp', function ($join) {
                $join->on('demp.id', '=', 'b.vehicleDeliveryCreatedBy')->whereNotIn('b.vehicleDeliveryCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })

            // ---- Payment total ----
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS paymentAmount
                    FROM payment
                    GROUP BY leadId
                ) p
            "), 'p.leadId', '=', 'l.id')

            ->select([
                // Lead
                'l.id',
                'l.leadNo',
                'l.leadStatus',
                'l.address',
                'l.createdType',
                DB::raw("COALESCE(ua.accountName, l.customerName) as customerName"),
                DB::raw("COALESCE(ua.mobileNo, l.mobileNo) as mobileNo"),
                'ct.cityName',
                'es.source',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),

                // Quotation
                'l.quotationNo',
                'l.totalAmount',
                'l.paymentType',
                'l.callResponse',
                'l.dmsEnquiryNo',
                'l.quotationCreatedType',
                'em.name as salesexecutiveName',
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                DB::raw("COALESCE(qcom.companyName, qbr.branchName, qemp.name) as quotationCreatedByName"),
                DB::raw("COALESCE(p.paymentAmount, 0) AS paymentAmount"),

                // Booking
                'b.bookingNo',
                'b.requestStatus',
                'b.createdType as bookingCreatedType',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("COALESCE(bcom.companyName, bbr.branchName, bemp.name) as bookingCreatedByName"),

                // Vehicle Delivery
                'b.isBooking',
                'b.invoiceNo',
                'b.invoiceAmount',
                'b.nomineeName',
                'b.relationNominee',
                'b.requiredChoiceNo',
                'b.suggestNo',
                'l.brokerStatus',
                'l.financeStatus',
                'b.vehicleDeliveryCreatedType',
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("COALESCE(dcom.companyName, dbr.branchName, demp.name) as deliveryCreatedByName"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            // Branch filter (NULL/0 = main branch)
            ->whereRaw('COALESCE(l.branchId, 0) = ?', [$branchId]);

        // Status filter (blank status = "Other")
        if ($status !== '__ALL__') {
            $base->whereRaw("COALESCE(NULLIF(TRIM(l.leadStatus), ''), 'Other') = ?", [$status]);
        }

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.leadNo', 'like', "%{$search}%")
                    ->orWhere('l.quotationNo', 'like', "%{$search}%")
                    ->orWhere('l.customerName', 'like', "%{$search}%")
                    ->orWhere('ua.accountName', 'like', "%{$search}%")
                    ->orWhere('l.mobileNo', 'like', "%{$search}%")
                    ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                    ->orWhere('l.address', 'like', "%{$search}%")
                    ->orWhere('ct.cityName', 'like', "%{$search}%")
                    ->orWhere('m.modelName', 'like', "%{$search}%")
                    ->orWhere('v.variantName', 'like', "%{$search}%")
                    ->orWhere('c.colourName', 'like', "%{$search}%")
                    ->orWhere('es.source', 'like', "%{$search}%")
                    ->orWhere('em.name', 'like', "%{$search}%")
                    ->orWhere('l.leadStatus', 'like', "%{$search}%")
                    ->orWhere('l.callResponse', 'like', "%{$search}%")
                    ->orWhere('l.paymentType', 'like', "%{$search}%")
                    ->orWhere('l.dmsEnquiryNo', 'like', "%{$search}%")
                    ->orWhere('l.createdType', 'like', "%{$search}%")
                    ->orWhere('b.bookingNo', 'like', "%{$search}%")
                    ->orWhere('b.invoiceNo', 'like', "%{$search}%")
                    ->orWhere('b.nomineeName', 'like', "%{$search}%")
                    ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                    ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                    ->orWhere('pd.motorNo', 'like', "%{$search}%")
                    ->orWhereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$search}%"])
                    ->orWhereRaw("COALESCE(qcom.companyName, qbr.branchName, qemp.name) like ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(l.date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        $filtered = (int) $base->count();

        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy('l.id', $orderDir)
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            return [
                'id'            => $r->id,

                // ---- Lead ----
                'date'          => $r->date,
                'leadNo'        => $r->leadNo,
                'customerName'  => $r->customerName,
                'mobileNo'      => $r->mobileNo ?? '',
                'address'       => $r->address,
                'cityName'      => $r->cityName,
                'source'        => $r->source,
                'createdByName' => $r->createdByName,
                'createdType'   => $r->createdType,

                // ---- Quotation ----
                'quotationNo'            => $r->quotationNo,
                'quotationData'          => $r->quotationData ?? '',
                'modelName'              => $r->modelName,
                'variantName'            => $r->variantName,
                'colourName'             => $r->colourName,
                'salesexecutiveName'     => $r->salesexecutiveName ?? '',
                'expectedPurchaseDate'   => $r->expectedPurchaseDate ?? '',
                'expectedDeliveryTime'   => $r->expectedDeliveryTime ?? '',
                'paymentType'            => $r->paymentType ?? '',
                'dmsEnquiryNo'           => $r->dmsEnquiryNo ?? '',
                'dmsEnquiryDate'         => $r->dmsEnquiryDate ?? '',
                'totalAmount'            => $r->totalAmount ?? '0',
                'quotationCreatedByName' => $r->quotationCreatedByName ?? '',
                'quotationCreatedType'   => $r->quotationCreatedType ?? '',
                'paymentAmount'          => $r->paymentAmount ?? '0',
                'callResponse'           => $r->callResponse ?? '',
                'leadStatus'             => trim((string) $r->leadStatus) !== '' ? $r->leadStatus : 'Other',

                // ---- Booking ----
                'bookingNo'            => $r->bookingNo,
                'bookingDate'          => $r->bookingDate ?? '',
                'chassisNo'            => $r->chassisNo,
                'batteryNo'            => $r->batteryNo,
                'motorNo'              => $r->motorNo,
                'bookingCreatedByName' => $r->bookingCreatedByName ?? '',
                'bookingCreatedType'   => $r->bookingCreatedType ?? '',
                'requestStatus'        => $r->requestStatus,

                // ---- Vehicle Delivery ----
                'isBooking'                  => $r->isBooking,
                'nomineeName'                => $r->nomineeName,
                'nomineeDateOfBirth'         => $r->nomineeDateOfBirth ?? '',
                'relationNominee'            => $r->relationNominee,
                'requiredChoiceNo'           => $r->requiredChoiceNo,
                'suggestNo'                  => $r->suggestNo,
                'invoiceNo'                  => $r->invoiceNo,
                'invoiceAmount'              => $r->invoiceAmount ?? '0',
                'brokerStatus'               => $r->brokerStatus,
                'financeStatus'              => $r->financeStatus,
                'deliveryCreatedByName'      => $r->deliveryCreatedByName ?? '',
                'vehicleDeliveryCreatedType' => $r->vehicleDeliveryCreatedType ?? '',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

}