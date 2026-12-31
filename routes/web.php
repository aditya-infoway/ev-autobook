<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// sales
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsercompanyController;
use App\Http\Controllers\AjaxLocationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\ColourController;
use App\Http\Controllers\EnquirytypeController;
use App\Http\Controllers\EnquirysourceController;
use App\Http\Controllers\ProfessionController;
use App\Http\Controllers\BankerController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\BrokerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UseraccountController;
use App\Http\Controllers\SchemeController;
use App\Http\Controllers\FinanceSchemeController;
use App\Http\Controllers\ExchangebonusController;
use App\Http\Controllers\VehicleitemController;
use App\Http\Controllers\AccessoriesitemController;
use App\Http\Controllers\VehiclePurchaseController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\AccessoriespurchaseController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FollowupController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SchemetypeController;
use App\Http\Controllers\VariantPriceController;
use App\Http\Controllers\SubDealerVariantPriceController;
use App\Http\Controllers\VehiclegroupController;
use App\Http\Controllers\VehiclePurchaseOrderController;
use App\Http\Controllers\AccessoriesPurchaseOrderController;
use App\Http\Controllers\VehicleStockTransferController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LabourCodeController;
use App\Http\Controllers\PartsCodeController;
use App\Http\Controllers\LadgerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\GatepassController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\CustomerVoiceController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\JobCardController;
use App\Http\Controllers\CompetitorModelController;
use App\Http\Controllers\GrnApprovalController;
use App\Http\Controllers\PaymentgroupController;
use App\Http\Controllers\ParttypeController;
use App\Http\Controllers\SparepartbrandController;
use App\Http\Controllers\SparepartitemController;
use App\Http\Controllers\SparepartPurchaseOrderController;
use App\Http\Controllers\SparepartpurchaseController;
use App\Http\Controllers\SparepartsalesController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\BranchLadgerController;
use App\Http\Controllers\BusinessdocumentController;
use App\Http\Controllers\CustomerDataController;
use App\Http\Controllers\RTOController;
use App\Http\Controllers\DirectsalesController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\FinanceRegisterController;
use App\Http\Controllers\GatepassEstimateController;
use App\Http\Controllers\JobCardCloseController;
use App\Http\Controllers\JobCardInvoiceController;
use App\Http\Controllers\JobCardSolutionController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\PurchaseRegisterController;
use App\Http\Controllers\SalesRegisterController;
use App\Http\Controllers\SourceWiseLeadController;
use App\Http\Controllers\ShiftController;

Route::get('/', function () {
    return redirect()->route('signin.form');
});

// Login routes
Route::get('/signin', [LoginController::class, 'showSigninForm'])->name('signin.form');
Route::post('/signin', [LoginController::class, 'signin'])->name('signin.submit');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// AJAX endpoints (GET)
Route::get('/api/states/{countryId}', [AjaxLocationController::class, 'states'])->name('api.states');
Route::get('/api/cities/{stateId}', [AjaxLocationController::class, 'cities'])->name('api.cities');
Route::get('/api/group', [AjaxLocationController::class, 'group'])->name('api.group');
Route::get('/api/branch/group', [AjaxLocationController::class, 'branchGroup'])->name('api.branch.group');

Route::middleware([
    \App\Http\Middleware\EnsureUserLoggedIn::class
])->group(function () {

    // Temporary Merged Profile Preview
    Route::get('/merged-profile-preview', function () {

        $companyId = \Illuminate\Support\Facades\Session::get('companyId');

        $company = \App\Models\Company::where('id', $companyId)->first();

        $usercompany = \App\Models\UserCompany::where('companyId', $companyId)->first();

        if (!$company || !$usercompany) {
            return redirect()->route('select-company')
                ->withErrors(['Company details not found.']);
        }

        $countries = \App\Models\Country::all();

        return view('pages.merged_profile', compact(
            'company',
            'usercompany',
            'countries'
        ));
    })->name('profile.preview');

    // select company
    Route::get('/select-company', [UsercompanyController::class, 'selectCompany'])->name('select-company');
    Route::post('/select-year', [UsercompanyController::class, 'selectYear'])->name('select-year');

    // create user company
    Route::get('/create-company', [UsercompanyController::class, 'createCompany'])->name('create-company');
    Route::post('/create-company', [UsercompanyController::class, 'store'])->name('company.store');
    Route::get('/edit-company', [UsercompanyController::class, 'edit'])->name('edit-company');
    Route::post('/update-company', [UsercompanyController::class, 'update'])->name('update-company');

    // Routes that require both login + company selection
    Route::middleware([\App\Http\Middleware\EnsureCompanySelected::class])->group(function () {

        // select role
        Route::get('/select-role', [UsercompanyController::class, 'selectRole'])->name('select-role');
        Route::post('/set-role', [UsercompanyController::class, 'setRole'])->name('set.role');

        Route::middleware(['role.selected'])->group(function () {

            // Category
            Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
            Route::get('/category/data', [CategoryController::class, 'getData'])->name('category.data');
            Route::get('/category/list', [CategoryController::class, 'categoriesList'])->name('category.list');
            Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
            Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
            Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
            Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');

            // Model
            Route::get('/model', [ModelController::class, 'index'])->name('model.index');
            Route::get('/model/data', [ModelController::class, 'getData'])->name('model.data');
            Route::get('/model/list', [ModelController::class, 'modelsList'])->name('model.list');
            Route::post('/model/store', [ModelController::class, 'store'])->name('model.store');
            Route::get('/model/edit/{id}', [ModelController::class, 'edit'])->name('model.edit');
            Route::post('/model/update/{id}', [ModelController::class, 'update'])->name('model.update');
            Route::delete('/model/delete/{id}', [ModelController::class, 'destroy'])->name('model.delete');

            // variant
            Route::get('/variant', [VariantController::class, 'index'])->name('variant.index');
            Route::get('/variant/data', [VariantController::class, 'getData'])->name('variant.data');
            Route::get('/variant/list', [VariantController::class, 'variantList'])->name('variant.list');
            Route::get('/colour-variant/list', [VariantController::class, 'colourVariantList'])->name('colour-variant.list');
            Route::post('/variant/store', [VariantController::class, 'store'])->name('variant.store');
            Route::get('/variant/edit/{id}', [VariantController::class, 'edit'])->name('variant.edit');
            Route::post('/variant/update/{id}', [VariantController::class, 'update'])->name('variant.update');
            Route::delete('/variant/delete/{id}', [VariantController::class, 'destroy'])->name('variant.delete');
            Route::get('/variant-details', [VariantController::class, 'getVariantDetails'])->name('variant.details');
            Route::get('/variant/accessories', [VariantController::class, 'getVariantAccessories'])->name('variant.accessories');

            // variant price
            Route::get('/variant-price', [VariantPriceController::class, 'index'])->name('variant-price.index');
            Route::get('/variant-price/data', [VariantPriceController::class, 'getData'])->name('variant-price.data');
            Route::get('/variant-price/list', [VariantPriceController::class, 'variantList'])->name('variant-price.list');
            Route::post('/variant-price/store/', [VariantPriceController::class, 'store'])->name('variant-price.store');
            Route::post('/variant-price/update/{id}', [VariantPriceController::class, 'update'])->name('variant-price.update');

            // sub dealer variant price
            Route::get('/sub-dealer-variant-price', [SubDealerVariantPriceController::class, 'index'])->name('sub-dealer-variant-price.index');
            Route::get('/sub-dealer-variant-price/data', [SubDealerVariantPriceController::class, 'getData'])->name('sub-dealer-variant-price.data');
            Route::get('/sub-dealer-variant-price/list', [SubDealerVariantPriceController::class, 'variantList'])->name('sub-dealer-variant-price.list');
            Route::post('/sub-dealer-variant-price/store/', [SubDealerVariantPriceController::class, 'store'])->name('sub-dealer-variant-price.store');
            Route::get('/sub-dealer-variant-price/edit/{id}', [SubDealerVariantPriceController::class, 'edit'])->name('sub-dealer-variant-price.edit');
            Route::post('/sub-dealer-variant-price/update/{id}', [SubDealerVariantPriceController::class, 'update'])->name('sub-dealer-variant-price.update');
            Route::post('/sub-dealer-variant-price/store-history/{id}', [SubDealerVariantPriceController::class, 'storeHistory'])->name('sub-dealer-variant-price.store-history');
            Route::get('/sub-dealer-variant-price/history-dates/{id}', [SubDealerVariantPriceController::class, 'historyDates'])->name('sub-dealer-variant-price.history-dates');
            Route::get('/sub-dealer-variant-price/history-list/{id}', [SubDealerVariantPriceController::class, 'historyList'])->name('sub-dealer-variant-price.history-list');

            // Colour
            Route::get('/colour', [ColourController::class, 'index'])->name('colour.index');
            Route::get('/colour/data', [ColourController::class, 'getData'])->name('colour.data');
            Route::get('/colour/list', [ColourController::class, 'colourList'])->name('colour.list');
            Route::post('/colour/store', [ColourController::class, 'store'])->name('colour.store');
            Route::get('/colour/edit/{id}', [ColourController::class, 'edit'])->name('colour.edit');
            Route::post('/colour/update/{id}', [ColourController::class, 'update'])->name('colour.update');
            Route::delete('/colour/delete/{id}', [ColourController::class, 'destroy'])->name('colour.delete');

            // Group
            Route::get('vehicle-group', [VehiclegroupController::class, 'index'])->name('vehicle-group.index');
            Route::get('/vehicle-group/data', [VehiclegroupController::class, 'getData'])->name('vehicle-group.data');
            Route::get('/vehicle-group/list', [VehiclegroupController::class, 'groupList'])->name('vehicle-group.list');
            Route::post('/vehicle-group/store', [VehiclegroupController::class, 'store'])->name('vehicle-group.store');
            Route::get('/vehicle-group/edit/{id}', [VehiclegroupController::class, 'edit'])->name('vehicle-group.edit');
            Route::post('/vehicle-group/update/{id}', [VehiclegroupController::class, 'update'])->name('vehicle-group.update');
            Route::delete('/vehicle-group/delete/{id}', [VehiclegroupController::class, 'destroy'])->name('vehicle-group.delete');

            // enquiry type
            Route::get('/enquiry-type', [EnquirytypeController::class, 'index'])->name('enquiry-type.index');
            Route::get('/enquiry-type/data', [EnquirytypeController::class, 'getData'])->name('enquiry-type.data');
            Route::post('/enquiry-type/store', [EnquirytypeController::class, 'store'])->name('enquiry-type.store');
            Route::get('/enquiry-type/edit/{id}', [EnquirytypeController::class, 'edit'])->name('enquiry-type.edit');
            Route::post('/enquiry-type/update/{id}', [EnquirytypeController::class, 'update'])->name('enquiry-type.update');
            Route::delete('/enquiry-type/delete/{id}', [EnquirytypeController::class, 'destroy'])->name('enquiry-type.delete');

            // enquiry source
            Route::get('/enquiry-source', [EnquirysourceController::class, 'index'])->name('enquiry-source.index');
            Route::get('/enquiry-source/data', [EnquirysourceController::class, 'getData'])->name('enquiry-source.data');
            Route::post('/enquiry-source/store', [EnquirysourceController::class, 'store'])->name('enquiry-source.store');
            Route::get('/enquiry-source/edit/{id}', [EnquirysourceController::class, 'edit'])->name('enquiry-source.edit');
            Route::post('/enquiry-source/update/{id}', [EnquirysourceController::class, 'update'])->name('enquiry-source.update');
            Route::delete('/enquiry-source/delete/{id}', [EnquirysourceController::class, 'destroy'])->name('enquiry-source.delete');

            // profession
            Route::get('/profession', [ProfessionController::class, 'index'])->name('profession.index');
            Route::get('/profession/data', [ProfessionController::class, 'getData'])->name('profession.data');
            Route::post('/profession/store', [ProfessionController::class, 'store'])->name('profession.store');
            Route::get('/profession/edit/{id}', [ProfessionController::class, 'edit'])->name('profession.edit');
            Route::post('/profession/update/{id}', [ProfessionController::class, 'update'])->name('profession.update');
            Route::delete('/profession/delete/{id}', [ProfessionController::class, 'destroy'])->name('profession.delete');

            // banker
            Route::get('/banker', [BankerController::class, 'index'])->name('banker.index');
            Route::get('/banker/data', [BankerController::class, 'getData'])->name('banker.data');
            Route::post('/banker/store', [BankerController::class, 'store'])->name('banker.store');
            Route::get('/banker/edit/{id}', [BankerController::class, 'edit'])->name('banker.edit');
            Route::post('/banker/update/{id}', [BankerController::class, 'update'])->name('banker.update');
            Route::delete('/banker/delete/{id}', [BankerController::class, 'destroy'])->name('banker.delete');

            // finance
            Route::get('/create-finance', [FinanceController::class, 'index'])->name('create-finance.index');
            Route::get('/create-finance/data', [FinanceController::class, 'getData'])->name('create-finance.data');
            Route::get('/create-finance/list', [FinanceController::class, 'financeList'])->name('create-finance.list');
            Route::post('/create-finance/store', [FinanceController::class, 'store'])->name('create-finance.store');
            Route::get('/create-finance/edit/{id}', [FinanceController::class, 'edit'])->name('create-finance.edit');
            Route::post('/create-finance/update/{id}', [FinanceController::class, 'update'])->name('create-finance.update');
            Route::delete('/create-finance/delete/{id}', [FinanceController::class, 'destroy'])->name('create-finance.delete');

            // broker
            Route::get('/create-broker', [BrokerController::class, 'index'])->name('create-broker');
            Route::get('/create-broker/data', [BrokerController::class, 'getData'])->name('create-broker.data');
            Route::get('/create-broker/list', [BrokerController::class, 'brokerList'])->name('create-broker.list');
            Route::post('/create-broker/store', [BrokerController::class, 'store'])->name('create-broker.store');
            Route::get('/create-broker/edit/{id}', [BrokerController::class, 'edit'])->name('create-broker.edit');
            Route::post('/create-broker/update/{id}', [BrokerController::class, 'update'])->name('create-broker.update');
            Route::delete('/create-broker/delete/{id}', [BrokerController::class, 'destroy'])->name('create-broker.delete');

            // Service
            Route::get('/service', [ServiceController::class, 'index'])->name('service.index');
            Route::get('/service/data', [ServiceController::class, 'getData'])->name('service.data');
            Route::post('/service/store', [ServiceController::class, 'store'])->name('service.store');
            Route::delete('/service/delete/{id}', [ServiceController::class, 'destroy'])->name('service.delete');
            Route::delete('/service/delete_all/{id}', [ServiceController::class, 'destroyAll'])->name('service.delete_all');
            Route::get('/service/by-model/{modelId}', [ServiceController::class, 'byModel'])->name('service.byModel');

            // shift
            Route::get('/create-shift', [ShiftController::class, 'index'])->name('create-shift');
            Route::get('/create-shift/data', [ShiftController::class, 'getData'])->name('create-shift.data');
            Route::post('/create-shift/store', [ShiftController::class, 'store'])->name('create-shift.store');
            Route::get('/create-shift/edit/{id}', [ShiftController::class, 'edit'])->name('create-shift.edit');
            Route::post('/create-shift/update/{id}', [ShiftController::class, 'update'])->name('create-shift.update');

            // festival master
            Route::get('/festival', [FestivalController::class, 'index'])->name('festival.index');
            Route::get('/festival/data', [FestivalController::class, 'getData'])->name('festival.data');
            Route::post('/festival/store', [FestivalController::class, 'store'])->name('festival.store');
            Route::get('/festival/edit/{id}', [FestivalController::class, 'edit'])->name('festival.edit');
            Route::post('/festival/update/{id}', [FestivalController::class, 'update'])->name('festival.update');
            Route::delete('/festival/delete/{id}', [FestivalController::class, 'destroy'])->name('festival.delete');

            // create account
            Route::get('/create-account', [UseraccountController::class, 'index'])->name('create-account.index');
            Route::get('/create-account/data', [UseraccountController::class, 'getData'])->name('create-account.data');
            Route::post('/user-create-account/store', [UseraccountController::class, 'store'])->name('user-create-account.store');
            Route::get('/user-create-account/edit/{id}', [UseraccountController::class, 'edit'])->name('user-create-account.edit');
            Route::post('/user-create-account/update/{id}', [UseraccountController::class, 'update'])->name('user-create-account.update');
            Route::get('/user-create-account', [UseraccountController::class, 'add'])->name('user-create-account.add');
            Route::get('/user-create-account/group/{id}', [UseraccountController::class, 'createAccount'])->name('user-create-account.group');
            Route::get('/user-create-account/chcckState/{id}', [UseraccountController::class, 'chcckState'])->name('user-create-account.chcckState');
            Route::get('/create-account/group-account-list/{id}', [UseraccountController::class, 'getGroupAccountList'])->name('create-account.group-account-list');
            Route::get('/create-account/customer-list', [UseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
            Route::get('/create-account/supplier-list', [UseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');
            Route::get('/create-account/sales-list', [UseraccountController::class, 'getSalesAccountList'])->name('create-account.sales-list');
            Route::get('/create-account/account-list', [UseraccountController::class, 'getAccountList'])->name('create-account.account-list');

            // branch
            Route::get('/create-branch', [BranchController::class, 'index'])->name('create-branch.index');
            Route::get('/create-branch/data', [BranchController::class, 'getData'])->name('create-branch.data');
            Route::post('/create-branch/store', [BranchController::class, 'store'])->name('create-branch.store');
            Route::get('/create-branch/edit/{id}', [BranchController::class, 'edit'])->name('create-branch.edit');
            Route::post('/create-branch/update/{id}', [BranchController::class, 'update'])->name('create-branch.update');
            Route::get('/create-branch/list', [BranchController::class, 'getList'])->name('create-branch.list');
            Route::get('/create-branch/data/{id}', [BranchController::class, 'getBranchData'])->name('create-branch-data');
            Route::get('/create-branch/get-department-list/{departmentType}', [BranchController::class, 'getDepartmentList'])->name('create-branch.get-department-list');
            Route::get('/create-branch/chcckState/{id}', [BranchController::class, 'chcckState'])->name('create-branch.chcckState');

            // employee
            Route::get('/create-employee', [EmployeeController::class, 'index'])->name('create-employee.index');
            Route::get('/create-employee/data', [EmployeeController::class, 'getData'])->name('create-employee.data');
            Route::post('/create-employee/store', [EmployeeController::class, 'store'])->name('create-employee.store');
            Route::get('/create-employee/edit/{id}', [EmployeeController::class, 'edit'])->name('create-employee.edit');
            Route::post('/create-employee/update/{id}', [EmployeeController::class, 'update'])->name('create-employee.update');
            Route::get('/role/get-department-list/{departmentType}', [EmployeeController::class, 'getDepartmentRoleList'])->name('role.get-department-list');

            // competitor-model
            Route::get('/competitor-model/list', [CompetitorModelController::class, 'list'])->name('competitor-model.list');
            Route::post('/competitor-model/store', [CompetitorModelController::class, 'store'])->name('competitor-model.store');

            // Group
            Route::get('payment-group', [PaymentgroupController::class, 'index'])->name('payment-group.index');
            Route::get('/payment-group/data', [PaymentgroupController::class, 'getData'])->name('payment-group.data');
            Route::get('/payment-group/list', [PaymentgroupController::class, 'groupList'])->name('payment-group.list');
            Route::post('/payment-group/store', [PaymentgroupController::class, 'store'])->name('payment-group.store');
            Route::get('/payment-group/edit/{id}', [PaymentgroupController::class, 'edit'])->name('payment-group.edit');
            Route::post('/payment-group/update/{id}', [PaymentgroupController::class, 'update'])->name('payment-group.update');
            Route::delete('/payment-group/delete/{id}', [PaymentgroupController::class, 'destroy'])->name('payment-group.delete');

            // part type
            Route::get('part-type', [ParttypeController::class, 'index'])->name('part-type.index');
            Route::get('/part-type/data', [ParttypeController::class, 'getData'])->name('part-type.data');
            Route::get('/part-type/list', [ParttypeController::class, 'partTypeList'])->name('part-type.list');
            Route::post('/part-type/store', [ParttypeController::class, 'store'])->name('part-type.store');
            Route::get('/part-type/edit/{id}', [ParttypeController::class, 'edit'])->name('part-type.edit');
            Route::post('/part-type/update/{id}', [ParttypeController::class, 'update'])->name('part-type.update');
            Route::delete('/part-type/delete/{id}', [ParttypeController::class, 'destroy'])->name('part-type.delete');

            Route::get('/spare-part-brand', [SparepartbrandController::class, 'index'])->name('spare-part-brand.index');
            Route::get('/spare-part-brand/data', [SparepartbrandController::class, 'getData'])->name('spare-part-brand.data');
            Route::post('/spare-part-brand/store', [SparepartbrandController::class, 'store'])->name('spare-part-brand.store');
            Route::get('/spare-part-brand/edit/{id}', [SparepartbrandController::class, 'edit'])->name('spare-part-brand.edit');
            Route::post('/spare-part-brand/update/{id}', [SparepartbrandController::class, 'update'])->name('spare-part-brand.update');
            Route::delete('/spare-part-brand/delete/{id}', [SparepartbrandController::class, 'destroy'])->name('spare-part-brand.delete');
            Route::get('/spare-part-brand/list', [SparepartbrandController::class, 'brandList'])->name('spare-part-brand.list');

            Route::get('/business-document', [BusinessdocumentController::class, 'index'])->name('business-document.index');
            Route::get('/business-document/data', [BusinessdocumentController::class, 'getData'])->name('business-document.data');
            Route::post('/business-document/store', [BusinessdocumentController::class, 'store'])->name('business-document.store');
            Route::get('/business-document/edit/{id}', [BusinessdocumentController::class, 'edit'])->name('business-document.edit');
            Route::post('/business-document/update/{id}', [BusinessdocumentController::class, 'update'])->name('business-document.update');
            Route::delete('/business-document/delete/{id}', [BusinessdocumentController::class, 'destroy'])->name('business-document.delete');

            // payment
            Route::get('/payment', [PaymentController::class, 'paymentView'])->name('payment.index');
            Route::get('/payment/data', [PaymentController::class, 'paymentData'])->name('payment.data');
            Route::post('/payment/store', [PaymentController::class, 'paymentSave'])->name('payment.store');
            Route::get('/payment-edit-data/{id}',  [PaymentController::class, 'paymentEditData'])->name('payment.edit-data');
            Route::post('/payment-update/{id}',    [PaymentController::class, 'paymentUpdate'])->name('payment.update');
            Route::post('/payment-delete/{id}',    [PaymentController::class, 'paymentDelete'])->name('payment.delete');

            // receipt
            Route::get('/receipt', [PaymentController::class, 'receiptView'])->name('receipt.index');
            Route::get('/receipt/data', [PaymentController::class, 'receiptData'])->name('receipt.data');
            Route::post('/receipt/store', [PaymentController::class, 'receiptSave'])->name('receipt.store');
            Route::get('/receipt-edit-data/{id}',  [PaymentController::class, 'receiptEditData'])->name('receipt.edit-data');
            Route::post('/receipt-update/{id}',    [PaymentController::class, 'receiptUpdate'])->name('receipt.update');
            Route::post('/receipt-delete/{id}',    [PaymentController::class, 'receiptDelete'])->name('receipt.delete');

            Route::get('/contra', [PaymentController::class, 'contraView'])->name('contra.index');
            Route::post('/contra/store', [PaymentController::class, 'contraSave'])->name('contra.store');
            Route::get('/contra/data', [PaymentController::class, 'contraData'])->name('contra.data');
            Route::get('/contra-edit-data/{id}', [PaymentController::class, 'contraEditData'])->name('contra.edit-data');
            Route::post('/contra-update/{id}',   [PaymentController::class, 'contraUpdate'])->name('contra.update');
            Route::post('/contra-delete/{id}',   [PaymentController::class, 'contraDelete'])->name('contra.delete');

            Route::get('/cash-receipt/unicode/{type}', [PaymentController::class, 'codeGenerate'])->name('cash-receipt.unicode');
            Route::get('/lead-payment_history/{id}', [PaymentController::class, 'leadPaymentHistory'])->name('lead-payment-history.leadPaymentHistory');
            Route::get('/cash-book', [PaymentController::class, 'cashBook'])->name('cash-book');
            Route::get('/cash-book/data', [PaymentController::class, 'cashBookData'])->name('cash-book.data');
            Route::get('/bank-book', [PaymentController::class, 'bankBook'])->name('bank-book');
            Route::get('/bank-book/data', [PaymentController::class, 'bankBookData'])->name('bank-book.data');
            Route::get('/journal-entries', [PaymentController::class, 'journalEntries'])->name('journal-entries');
            Route::post('/journal-entries/store', [PaymentController::class, 'journalEntriesSave'])->name('journal-entries.store');
            Route::get('/journal-entries/data', [PaymentController::class, 'journalEntriesData'])->name('journal-entries.data');
            Route::get('/voucher/preview/{id}', [PaymentController::class, 'preview'])->name('voucher.preview');
            Route::get('/cash-bank-payment/edit/{id}', [PaymentController::class, 'cashBankPaymentEdit'])->name('cash-bank-payment.edit');
            Route::post('/cash-bank-payment/invoice-upload/{id}', [PaymentController::class, 'cashBankPaymentInvoiceUpload'])->name('cash-bank-payment.invoice-upload');
            Route::get('/payment/purchase-bills', [PaymentController::class, 'purchaseBillList'])->name('payment.purchase-bills');
            Route::get('/payment/sales-bills', [PaymentController::class, 'salesBillList'])->name('payment.sales-bills');

            Route::get('payment-pending', [PaymentController::class, 'paymentPendingView'])->name('payment-pending');
            Route::get('payment-pending/data', [PaymentController::class, 'paymentPendingData'])->name('payment-pending.data');
            Route::get('payment-approval', [PaymentController::class, 'paymentApprovalView'])->name('payment-approval');
            Route::get('payment-approval/data', [PaymentController::class, 'paymentApprovalData'])->name('payment-approval.data');
            Route::post('payment-approval/verify/{id}', [PaymentController::class, 'paymentVerify'])->name('payment-approval.verify');
            Route::post('payment-approval/reject/{id}', [PaymentController::class, 'paymentReject'])->name('payment-approval.reject');
            Route::get('payment-rejected', [PaymentController::class, 'paymentRejectedView'])->name('payment-rejected');
            Route::get('payment-rejected/data', [PaymentController::class, 'paymentRejectedData'])->name('payment-rejected.data');

            Route::get('payment-deleted', [PaymentController::class, 'paymentDeletedView'])->name('payment-deleted');
            Route::get('payment-deleted/data', [PaymentController::class, 'paymentDeletedData'])->name('payment-deleted.data');

            Route::get('branch-payment-pending', [PaymentController::class, 'branchPaymentPendingView'])->name('branch-payment-pending');
            Route::get('branch-payment-pending/data', [PaymentController::class, 'branchPaymentPendingData'])->name('branch-payment-pending.data');
            Route::get('branch-payment-approval', [PaymentController::class, 'branchPaymentApprovalView'])->name('branch-payment-approval');
            Route::get('branch-payment-approval/data', [PaymentController::class, 'branchPaymentApprovalData'])->name('branch-payment-approval.data');
            Route::post('branch-payment-approval/verify/{id}', [PaymentController::class, 'branchPaymentVerify'])->name('branch-payment-approval.verify');
            Route::post('branch-payment-approval/reject/{id}', [PaymentController::class, 'branchPaymentReject'])->name('branch-payment-approval.reject');
            Route::get('branch-payment-rejected', [PaymentController::class, 'branchPaymentRejectedView'])->name('branch-payment-rejected');
            Route::get('branch-payment-rejected/data', [PaymentController::class, 'branchPaymentRejectedData'])->name('branch-payment-rejected.data');

            Route::get('branch-payment-deleted', [PaymentController::class, 'branchPaymentDeletedView'])->name('branch-payment-deleted');
            Route::get('branch-payment-deleted/data', [PaymentController::class, 'branchPaymentDeletedData'])->name('branch-payment-deleted.data');

            Route::view('/comming-soon', 'pages.comming_soon')->name('comming-soon');

            // sales
            Route::middleware([
                'module.mode:sales'
            ])->group(function () {

                // dashboard 
                Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
                Route::get('/employee-dashboard', [DashboardController::class, 'employeeDashboard'])->name('employee-dashboard');
                Route::get('/dashboard-count', [DashboardController::class, 'dashboardCount'])->name('dashboard-count');
                Route::get('/employee-dashboard-data', [DashboardController::class, 'employeeDashboardData'])->name('employee-dashboard-data');
                Route::get('/dashboard-follow-up', [DashboardController::class, 'followUpReport'])->name('dashboard-follow-up');
                Route::get('/employee-lead/data', [DashboardController::class, 'employeeLeadData'])->name('employee-lead.data');
                Route::get('/employee-lead/{id}', [DashboardController::class, 'employeeLead'])->name('employee-lead');
                Route::get('/account-dashboard-data', [DashboardController::class, 'accountDashboardData'])->name('account-dashboard-data');
                Route::get('/account-day-balance', [DashboardController::class, 'accountDayBalance'])->name('account-day-balance');
                Route::get('/account-due-payments', [DashboardController::class, 'accountDuePayments'])->name('account-due-payments');

                Route::get('/inventory-overview', [StockController::class, 'inventoryOverview'])->name('inventory-overview');
                Route::get('/inventory-overview-report-chart', [StockController::class, 'inventoryOverviewChart'])->name('inventory-overview.report-chart');
                Route::get('/inventory-overviewdata', [StockController::class, 'inventoryOverviewData'])->name('inventory-overview.data');
                Route::get('/branch-wise-inventory', [StockController::class, 'branchWiseInventory'])->name('branch-wise-inventory');
                Route::get('/stock/branch-wise-inventory-data', [StockController::class, 'branchWiseInventoryData'])->name('stock.branchWiseInventoryData');
                Route::get('stock/branch-wise-inventory/detail', [StockController::class, 'branchWiseInventoryDetail'])->name('stock.branchWiseInventoryDetail');

                Route::get('/b2c-report', [StockController::class, 'b2cReport'])->name('b2c-report');
                Route::get('/b2c-report/data', [StockController::class, 'b2cReportGetData'])->name('b2c-report.data');
                Route::get('/pl/b2b-report', [StockController::class, 'b2bReport'])->name('pl.b2b-report');
                Route::get('/pl/b2b-report/data', [StockController::class, 'b2bReportGetData'])->name('pl.b2b-report.data');

                // profile
                Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
                Route::post('/profile-update', [ProfileController::class, 'update'])->name('profile.update');
                Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');

                // settings
                Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
                Route::post('/settings/exchange-market-price', [SettingsController::class, 'updateExchangeMarketPrice'])->name('settings-exchange-market-price');
                Route::post('/settings/grn-manage', [SettingsController::class, 'updateGRNManage'])->name('settings-grn-manage');
                Route::post('/settings/quotation', [SettingsController::class, 'updateSettingsQuotation'])->name('settings-quotation');
                Route::post('/settings/chassis-approval', [SettingsController::class, 'updateChassisApproval'])->name('settings-chassis-approval');
                Route::post('/settings/document-info', [SettingsController::class, 'updateDocumentInfo'])->name('settings-document-info');
                Route::post('/settings/vehicle-images', [SettingsController::class, 'updateVehicleImages'])->name('settings-vehicle-images');
                Route::post('/settings/grn-approval', [SettingsController::class, 'updateGRNApprovalSetting'])->name('settings-grn-approval');
                Route::post('/settings/advanced-lead', [SettingsController::class, 'updateAdvancedLeadSetting'])->name('settings-advanced-lead');
                Route::post('/settings/email-message', [SettingsController::class, 'updateEmailMessageSetting'])->name('settings-email-message');
                Route::post('/settings/service-reminder-days', [SettingsController::class, 'updateServiceReminderDays'])->name('settings-service-reminder-days');
                Route::post('/settings/terms-condition', [SettingsController::class, 'updateTermsCondition'])->name('settings-terms-condition');
                Route::post('/settings/quotation-edit-after-booking', [SettingsController::class, 'updateQuotationEditAfterBooking'])->name('settings-quotation-edit-after-booking');

                // scheme tpye
                Route::get('/scheme-type', [SchemetypeController::class, 'index'])->name('scheme-type.index');
                Route::get('/scheme-type/data', [SchemetypeController::class, 'getData'])->name('scheme-type.data');
                Route::post('/scheme-type/store', [SchemetypeController::class, 'store'])->name('scheme-type.store');
                Route::get('/scheme-type/edit/{id}', [SchemetypeController::class, 'edit'])->name('scheme-type.edit');
                Route::post('/scheme-type/update/{id}', [SchemetypeController::class, 'update'])->name('scheme-type.update');
                Route::delete('/scheme-type/delete/{id}', [SchemetypeController::class, 'destroy'])->name('scheme-type.delete');

                // scheme
                Route::get('/scheme', [SchemeController::class, 'index'])->name('scheme.index');
                Route::get('/scheme/data', [SchemeController::class, 'getData'])->name('scheme.data');
                Route::post('/scheme/store', [SchemeController::class, 'store'])->name('scheme.store');
                Route::get('/scheme/edit/{id}', [SchemeController::class, 'edit'])->name('scheme.edit');
                Route::post('/scheme/update/{id}', [SchemeController::class, 'update'])->name('scheme.update');
                Route::delete('/scheme/delete/{id}', [SchemeController::class, 'destroy'])->name('scheme.delete');
                Route::get('/scheme/list', [SchemeController::class, 'list'])->name('scheme.list');
                Route::get('/scheme/variant/list', [SchemeController::class, 'schemeVariantList'])->name('scheme.variant.list');
                Route::get('/scheme/colour/list',  [SchemeController::class, 'schemeColourList'])->name('scheme.colour.list');

                // finance scheme
                Route::get('/finance-scheme', [FinanceSchemeController::class, 'index'])->name('finance-scheme.index');
                Route::get('/finance-scheme/data', [FinanceSchemeController::class, 'getData'])->name('finance-scheme.data');
                Route::post('/finance-scheme/store', [FinanceSchemeController::class, 'store'])->name('finance-scheme.store');
                Route::get('/finance-scheme/edit/{id}', [FinanceSchemeController::class, 'edit'])->name('finance-scheme.edit');
                Route::post('/finance-scheme/update/{id}', [FinanceSchemeController::class, 'update'])->name('finance-scheme.update');
                Route::delete('/finance-scheme/delete/{id}', [FinanceSchemeController::class, 'destroy'])->name('finance-scheme.delete');
                Route::get('/get-finance-scheme/{id}', [FinanceSchemeController::class, 'getFinanceSchemeData'])->name('get-finance-scheme');
                Route::get('/finance-scheme/list', [FinanceSchemeController::class, 'financeSchemeList'])->name('finance-scheme.list');

                // exchange-bonus
                Route::get('/exchange-bonus', [ExchangebonusController::class, 'index'])->name('exchange-bonus.index');
                Route::get('/exchange-bonus/data', [ExchangebonusController::class, 'getData'])->name('exchange-bonus.data');
                Route::post('/exchange-bonus/store', [ExchangebonusController::class, 'store'])->name('exchange-bonus.store');
                Route::get('/exchange-bonus/edit/{id}', [ExchangebonusController::class, 'edit'])->name('exchange-bonus.edit');
                Route::post('/exchange-bonus/update/{id}', [ExchangebonusController::class, 'update'])->name('exchange-bonus.update');
                Route::delete('/exchange-bonus/delete/{id}', [ExchangebonusController::class, 'destroy'])->name('exchange-bonus.delete');
                Route::post('/exchange-bonus-check', [ExchangebonusController::class, 'exchangeBonusCheck'])->name('exchange-bonus-check');

                // labour-code
                Route::get('/labour-code', [LabourCodeController::class, 'index'])->name('labour-code.index');
                Route::get('/labour-code/data', [LabourCodeController::class, 'getData'])->name('labour-code.data');
                Route::post('/labour-code/store', [LabourCodeController::class, 'store'])->name('labour-code.store');
                Route::get('/labour-code/edit/{id}', [LabourCodeController::class, 'edit'])->name('labour-code.edit');
                Route::post('/labour-code/update/{id}', [LabourCodeController::class, 'update'])->name('labour-code.update');
                Route::delete('/labour-code/delete/{id}', [LabourCodeController::class, 'destroy'])->name('labour-code.delete');
                Route::get('/labour-code/get', [LabourCodeController::class, 'labourCodeGet'])->name('labour-code-get');

                // parts
                Route::get('/parts', [PartsCodeController::class, 'index'])->name('parts.index');
                Route::get('/parts/data', [PartsCodeController::class, 'getData'])->name('parts.data');
                Route::post('/parts/store', [PartsCodeController::class, 'store'])->name('parts.store');
                Route::get('/parts/edit/{id}', [PartsCodeController::class, 'edit'])->name('parts.edit');
                Route::post('/parts/update/{id}', [PartsCodeController::class, 'update'])->name('parts.update');
                Route::delete('/parts/delete/{id}', [PartsCodeController::class, 'destroy'])->name('parts.delete');
                Route::get('/parts/get', [PartsCodeController::class, 'partsGet'])->name('parts-get');

                // customer-voice
                Route::get('/customer-voice', [CustomerVoiceController::class, 'index'])->name('customer-voice.index');
                Route::get('/customer-voice/data', [CustomerVoiceController::class, 'getData'])->name('customer-voice.data');
                Route::post('/customer-voice/store', [CustomerVoiceController::class, 'store'])->name('customer-voice.store');
                Route::get('/customer-voice/edit/{id}', [CustomerVoiceController::class, 'edit'])->name('customer-voice.edit');
                Route::post('/customer-voice/update/{id}', [CustomerVoiceController::class, 'update'])->name('customer-voice.update');
                Route::delete('/customer-voice/delete/{id}', [CustomerVoiceController::class, 'destroy'])->name('customer-voice.delete');

                // complaint
                Route::get('/complaint', [ComplaintController::class, 'index'])->name('complaint.index');
                Route::get('/complaint/data', [ComplaintController::class, 'getData'])->name('complaint.data');
                Route::post('/complaint/store', [ComplaintController::class, 'store'])->name('complaint.store');
                Route::get('/complaint/edit/{id}', [ComplaintController::class, 'edit'])->name('complaint.edit');
                Route::post('/complaint/update/{id}', [ComplaintController::class, 'update'])->name('complaint.update');
                Route::delete('/complaint/delete/{id}', [ComplaintController::class, 'destroy'])->name('complaint.delete');

                // solution
                Route::get('/solution', [SolutionController::class, 'index'])->name('solution.index');
                Route::get('/solution/data', [SolutionController::class, 'getData'])->name('solution.data');
                Route::post('/solution/store', [SolutionController::class, 'store'])->name('solution.store');
                Route::get('/solution/edit/{id}', [SolutionController::class, 'edit'])->name('solution.edit');
                Route::post('/solution/update/{id}', [SolutionController::class, 'update'])->name('solution.update');
                Route::delete('/solution/delete/{id}', [SolutionController::class, 'destroy'])->name('solution.delete');
                Route::get('/solution/list', [SolutionController::class, 'solutionList'])->name('solution.list');

                // create item
                Route::get('/create-item', [VehicleitemController::class, 'index'])->name('create-item.index');
                Route::get('/create-item/data', [VehicleitemController::class, 'getData'])->name('create-item.data');
                Route::post('/create-item/store', [VehicleitemController::class, 'store'])->name('create-item.store');
                Route::get('/create-item/edit/{id}', [VehicleitemController::class, 'edit'])->name('create-item.edit');
                Route::post('/create-item/update/{id}', [VehicleitemController::class, 'update'])->name('create-item.update');
                Route::delete('/create-item/delete/{id}', [VehicleitemController::class, 'destroy'])->name('create-item.delete');
                Route::get('/create-item/get-items', [VehicleitemController::class, 'getItems'])->name('vehicle-item-get');
                Route::post('/create-item/vehicle-item-price-history', [VehicleitemController::class, 'getPurchasePriceHistory'])->name('vehicle-item-price-history');

                // accessories item
                Route::get('/accessories-item', [AccessoriesitemController::class, 'index'])->name('accessories-item');
                Route::get('/accessories-item/data', [AccessoriesitemController::class, 'getData'])->name('accessories-item.data');
                Route::post('/accessories-item/store', [AccessoriesitemController::class, 'store'])->name('accessories-item.store');
                Route::get('/accessories-item/edit/{id}', [AccessoriesitemController::class, 'edit'])->name('accessories-item.edit');
                Route::post('/accessories-item/update/{id}', [AccessoriesitemController::class, 'update'])->name('accessories-item.update');
                Route::delete('/accessories-item/delete/{id}', [AccessoriesitemController::class, 'destroy'])->name('accessories-item.delete');
                Route::get('/accessories-item/list', [AccessoriesitemController::class, 'accessoriesItemList'])->name('accessories-item.list');
                Route::get('/accessories-item/get-items', [AccessoriesitemController::class, 'getItems'])->name('accessories-item-get');

                // ---- Barcode routes ----
                Route::get('/accessories-item/generate-barcode', [AccessoriesitemController::class, 'getNextBarcode'])->name('accessories-item.generate-barcode');
                Route::post('/accessories-item/set-barcode/{id}', [AccessoriesitemController::class, 'setBarcode'])->name('accessories-item.set-barcode');
                Route::post('/accessories-item/auto-generate-barcode/{id}', [AccessoriesitemController::class, 'autoGenerateBarcode'])->name('accessories-item.auto-generate-barcode');
                Route::post('/accessories-item/bulk-generate-barcode', [AccessoriesitemController::class, 'bulkAutoGenerateBarcode'])->name('accessories-item.bulk-generate-barcode');
                Route::get('/accessories-item/barcode/{barcode}', [AccessoriesitemController::class, 'getItemByBarcode'])->name('accessories-item.get-by-barcode');
                Route::get('/accessories-item/barcode-manager', [AccessoriesitemController::class, 'barcodeManagerIndex'])->name('accessories-item.barcode-manager');
                Route::get('/accessories-item/barcode-manager/data', [AccessoriesitemController::class, 'barcodeManagerData'])->name('accessories-item.barcode-manager-data');

                // purchase
                Route::get('/vehicle-purchase', [VehiclePurchaseController::class, 'index'])->name('vehicle-purchase');
                Route::get('/vehicle-purchase/data', [VehiclePurchaseController::class, 'getData'])->name('vehicle-purchase.data');
                Route::post('/purchase/transport/update', [VehiclePurchaseController::class, 'updateTransportDetails'])->name('purchase.transport.update');
                Route::get('/vehicle-purchase-entry', [VehiclePurchaseController::class, 'add'])->name('vehicle-purchase-entry');
                Route::post('/vehicle-purchase-entry/store', [VehiclePurchaseController::class, 'store'])->name('vehicle-purchase-entry.store');
                Route::delete('/vehicle-purchase-entry/delete/{id}', [VehiclePurchaseController::class, 'destroy'])->name('vehicle-purchase-entry.destroy');
                Route::get('/vehicle-purchase-edit/{id}', [VehiclePurchaseController::class, 'edit'])->name('vehicle-purchase-edit');
                Route::post('/vehicle-purchase/update', [VehiclePurchaseController::class, 'update'])->name('vehicle-purchase.update');
                Route::get('/vehicle-purchase-item/{id}', [VehiclePurchaseController::class, 'purchaseItemView'])->name('vehicle-purchase-item.view');
                Route::post('/vehicle-purchase-item/update/{id}', [VehiclePurchaseController::class, 'purchaseDetailsUpdate'])->name('vehicle-purchase-item.update');
                Route::get('vehicle-purchase-item/view/{id}', [VehiclePurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');
                Route::post('/vehicle-purchase/gst-portal-update', [VehiclePurchaseController::class, 'updateGstPortalSubmission'])->name('vehicle-purchase.gst-portal-update');
                Route::post('/purchase/check-duplicate-chassis-battery', [VehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('/purchase-order', [VehiclePurchaseController::class, 'purchaseOrder'])->name('purchase-order');
                Route::get('/purchase-order/data', [VehiclePurchaseController::class, 'purchaseOrderData'])->name('purchase-order.data');
                Route::get('/purchase-order-details/{id}/{qty}', [VehiclePurchaseController::class, 'purchaseOrderDetails'])->name('purchase-order-details');
                Route::get('/purchase-order-details/data', [VehiclePurchaseController::class, 'purchaseOrderDetailsData'])->name('purchase-order-details.data');
                Route::get('/vehicle-serial-register', [VehiclePurchaseController::class, 'vehicleSerialRegister'])->name('vehicle-serial-register');
                Route::get('/vehicle-serial-register/data', [VehiclePurchaseController::class, 'vehicleSerialRegisterData'])->name('vehicle-serial-register.data');

                Route::get('/grn-approval', [GrnApprovalController::class, 'index'])->name('grn-approval');
                Route::get('/grn-approval/data', [GrnApprovalController::class, 'getData'])->name('grn-approval.data');
                Route::get('/grn-approval/{id}', [GrnApprovalController::class, 'show'])->name('grn-approval.show');
                Route::post('/grn-approval/{id}/approve', [GrnApprovalController::class, 'approve'])->name('grn-approval.approve');

                // accessories purchase
                Route::get('/purchase-accessories-register', [AccessoriespurchaseController::class, 'index'])->name('purchase-accessories-register');
                Route::get('/accessories-purchase-entry', [AccessoriespurchaseController::class, 'add'])->name('accessories-purchase-entry');
                Route::post('/accessories-purchase-entry/store', [AccessoriespurchaseController::class, 'store'])->name('accessories-purchase-entry.store');
                Route::get('/purchase-accessories-register/data', [AccessoriespurchaseController::class, 'getData'])->name('purchase-accessories-register.data');
                Route::get('/accessories-purchase-item/{id}', [AccessoriespurchaseController::class, 'purchaseItemView'])->name('accessories-purchase-item.view');
                Route::post('/accessories-purchase/transport/update', [AccessoriespurchaseController::class, 'updateTransportDetails'])->name('accessories-purchase.transport.update');
                Route::post('/accessories-purchase-item/update/{id}', [AccessoriespurchaseController::class, 'purchaseDetailsUpdate'])->name('accessories-purchase-item.update');
                Route::post('/accessories-purchase/gst-portal-update', [AccessoriespurchaseController::class, 'updateGstPortalSubmission'])->name('accessories-purchase.gst-portal-update');
                Route::get('/accessories-item/check-code/{id}/{code}', [AccessoriespurchaseController::class, 'checkCode']);
                Route::get('/accessories-allot', [AccessoriespurchaseController::class, 'accessoriesAllot'])->name('accessories-allot');
                Route::get('/accessories-allot/data', [AccessoriespurchaseController::class, 'accessoriesAllotData'])->name('accessories-allot.data');
                Route::get('/accessories-allot-details/{id}', [AccessoriespurchaseController::class, 'accessoriesAllotDetails'])->name('accessories-allot-details');
                Route::post('/accessories-allot/confirm', [AccessoriespurchaseController::class, 'confirmAccessoriesAllot'])->name('accessories.allot.confirm');
                Route::post('/accessories-allot/status', [AccessoriespurchaseController::class, 'accessoriesAllotStatusChange'])->name('accessories.allot.status');
                Route::get('/accessories-stock-report', [AccessoriespurchaseController::class, 'accessoriesStockReport'])->name('accessories-stock-report');
                Route::get('/accessories-stock-report/data', [AccessoriespurchaseController::class, 'accessoriesStockReportData'])->name('accessories-stock-report.data');
                Route::get('/accessories-stock-report-details/data', [AccessoriespurchaseController::class, 'accessoriesStockReportDetailsData'])->name('accessories-stock-report-details.data');
                Route::get('/accessories-stock-report-details/{id}', [AccessoriespurchaseController::class, 'accessoriesStockReportDetails'])->name('accessories-stock-report-details');
                Route::get('/accessories-stock-details/modal', [AccessoriespurchaseController::class, 'accessoriesStockModalData'])->name('accessories-stock-details.modal');
                Route::get('/accessories-register', [AccessoriespurchaseController::class, 'accessoriesRegister'])->name('accessories-register');
                Route::get('/accessories-register/data', [AccessoriespurchaseController::class, 'accessoriesRegisterData'])->name('accessories-register.date');
                Route::post('/accessories-allot-view', [AccessoriespurchaseController::class, 'accessoriesAllotView'])->name('accessories-allot.view');

                // vehicle purchase order
                Route::get('/vehicle-purchase-order', [VehiclePurchaseOrderController::class, 'index'])->name('vehicle-purchase-order');
                Route::get('/vehicle-purchase-order/data', [VehiclePurchaseOrderController::class, 'getData'])->name('vehicle-purchase-order.data');
                Route::get('/vehicle-purchase-order-add', [VehiclePurchaseOrderController::class, 'add'])->name('vehicle-purchase-order-add');
                Route::post('/vehicle-purchase-order/store', [VehiclePurchaseOrderController::class, 'store'])->name('vehicle-purchase-order.store');
                Route::get('/vehicle-purchase-order-edit/{id}', [VehiclePurchaseOrderController::class, 'edit'])->name('vehicle-purchase-order-edit');
                Route::post('/vehicle-purchase-order/update', [VehiclePurchaseOrderController::class, 'update'])->name('vehicle-purchase-order.update');
                Route::get('/vehicle-purchase-order/get-data', [VehiclePurchaseOrderController::class, 'orderData'])->name('vehicle-purchase-order.get-data');

                // accessories purchase order
                Route::get('/accessories-purchase-order', [AccessoriesPurchaseOrderController::class, 'index'])->name('accessories-purchase-order');
                Route::get('/accessories-purchase-order/data', [AccessoriesPurchaseOrderController::class, 'getData'])->name('accessories-purchase-order.data');
                Route::get('/accessories-purchase-order-add', [AccessoriesPurchaseOrderController::class, 'add'])->name('accessories-purchase-order-add');
                Route::post('/accessories-purchase-order/store', [AccessoriesPurchaseOrderController::class, 'store'])->name('accessories-purchase-order.store');
                Route::get('/accessories-purchase-order-edit/{id}', [AccessoriesPurchaseOrderController::class, 'edit'])->name('accessories-purchase-order-edit');
                Route::post('/accessories-purchase-order/update', [AccessoriesPurchaseOrderController::class, 'update'])->name('accessories-purchase-order.update');
                Route::get('/accessories-purchase-order/get-data', [AccessoriesPurchaseOrderController::class, 'orderData'])->name('accessories-purchase-order.get-data');

                Route::get('/purchase-register', [PurchaseRegisterController::class, 'index'])->name('purchase-register');
                Route::get('/purchase-register-data', [PurchaseRegisterController::class, 'getData'])->name('purchase-register.data');

                // stock
                Route::get('/vehicle-stock-register', [StockController::class, 'index'])->name('vehicle-stock-register');
                Route::get('/vehicle-stock-register/data', [StockController::class, 'getData'])->name('vehicle-stock-register.data');
                Route::get('/sold-out-stock', [StockController::class, 'soldOutStock'])->name('sold-out-stock');
                Route::get('/sold-out-stock/data', [StockController::class, 'soldOutData'])->name('sold-out-stock.data');
                Route::post('/vehicle-stock/update-status/{id}', [StockController::class, 'updateStatus'])->name('vehicle-stock.update-status');
                Route::get('/alloted-inventory', [StockController::class, 'allotedInventory'])->name('alloted-inventory');
                Route::get('/alloted-inventory/data', [StockController::class, 'allotedInventoryData'])->name('alloted-inventory.data');
                Route::get('/inventory-overview', [StockController::class, 'inventoryOverview'])->name('inventory-overview');
                Route::get('/inventory-overview-report-chart', [StockController::class, 'inventoryOverviewChart'])->name('inventory-overview.report-chart');
                Route::get('/inventory-overviewdata', [StockController::class, 'inventoryOverviewData'])->name('inventory-overview.data');

                Route::get('/chassis-register', [StockController::class, 'chassisRegister'])->name('chassis-register');
                Route::get('/chassis-register/data', [StockController::class, 'chassisRegisterData'])->name('chassis-register.data');
                Route::get('/stock-history/{encId}', [StockController::class, 'stockHistory'])->name('stock.history');

                // vehicle ledger
                Route::get('/vehicle-ledger', [StockController::class, 'vehicleLedger'])->name('vehicle-ledger');
                Route::get('/vehicle-ledger/data', [StockController::class, 'vehicleLedgerData'])->name('vehicle-ledger.data');

                // stock transfer
                Route::get('/vehicle-stock-transfer', [VehicleStockTransferController::class, 'index'])->name('vehicle-stock-transfer');
                Route::get('/vehicle-stock-transfer/data', [VehicleStockTransferController::class, 'getData'])->name('vehicle-stock-transfer.data');
                Route::get('/vehicle-stock-transfer-entry', [VehicleStockTransferController::class, 'add'])->name('vehicle-stock-transfer-entry');
                Route::post('/vehicle-stock-transfer/store', [VehicleStockTransferController::class, 'store'])->name('vehicle-stock-transfer.store');
                Route::get('/vehicle-stock-transfer/items/{id}', [VehicleStockTransferController::class, 'getItems'])->name('vehicle-stock-transfer.items');
                Route::get('/vehicle-stock-transfer/view/{id}', [VehicleStockTransferController::class, 'show'])->name('vehicle-stock-transfer.show');
                Route::post('/vehicle-stock-transfer/verify-item/{encId}', [VehicleStockTransferController::class, 'verifyItem'])->name('vehicle-stock-transfer.verify-item');
                Route::get('vehicle-stock-transfer/sub-dealer-variant-data/{purchasedetailsId}', [VehicleStockTransferController::class, 'getSubDealerVariantData'])->name('vehicle-stock-transfer.sub_dealer_variant_data');
                Route::get('/vehicle-stock-transfer/sub-dealer-price-dates/{purchasedetailsId}', [VehicleStockTransferController::class, 'getSubDealerPriceDates'])->name('vehicle-stock-transfer.sub-dealer-price-dates');
                Route::get('/vehicle-stock-transfer/edit/{id}', [VehicleStockTransferController::class, 'edit'])->name('vehicle-stock-transfer.edit');
                Route::post('/vehicle-stock-transfer/update/{id}', [VehicleStockTransferController::class, 'update'])->name('vehicle-stock-transfer.update');
                Route::post('/vehicle-stock-approval/reject-item/{encId}', [VehicleStockTransferController::class, 'rejectItem'])->name('vehicle-stock-approval.reject-item');

                Route::get('/stock-reject-report', [VehicleStockTransferController::class, 'rejectReport'])->name('stock-reject-report');
                Route::get('/stock-reject-report/data', [VehicleStockTransferController::class, 'rejectReportData'])->name('stock-reject-report.data');

                Route::get('/vehicle-stock-approval', [VehicleStockTransferController::class, 'approvalIndex'])->name('vehicle-stock-approval');
                Route::get('/vehicle-stock-approval/data', [VehicleStockTransferController::class, 'approvalGetData'])->name('vehicle-stock-approval.data');
                Route::get('/vehicle-stock-approval/view/{id}', [VehicleStockTransferController::class, 'approvalShow'])->name('vehicle-stock-approval.show');

                Route::get('/b2b-report', [VehicleStockTransferController::class, 'b2bReport'])->name('b2b-report');
                Route::get('/b2b-report/data', [VehicleStockTransferController::class, 'b2bReportGetData'])->name('b2b-report.data');
                Route::get('/b2b-report/details/data', [VehicleStockTransferController::class, 'b2bReportDetailsData'])->name('b2b-report-details.data');
                Route::get('/b2b-report/details/{id}', [VehicleStockTransferController::class, 'b2bReportDetails'])->name('b2b-report.details');

                Route::get('/branch-wise-lead', [LeadController::class, 'branchWiseLead'])->name('branch-wise-lead');
                Route::get('/branch-wise-lead-data', [LeadController::class, 'branchWiseLeadData'])->name('branch-wise-lead.data');
                Route::get('/branch-wise-lead/details', [LeadController::class, 'branchWiseLeadDetails'])->name('branch-wise-lead.details');
                Route::post('/branch-wise-lead/details-data', [LeadController::class, 'branchWiseLeadDetailsData'])->name('branch-wise-lead.details.data');

                // Create Lead
                Route::get('/create-lead', [LeadController::class, 'index'])->name('create-lead');
                Route::post('/create-lead/store', [LeadController::class, 'store'])->name('create-lead.store');
                Route::get('/create-lead/data', [LeadController::class, 'getData'])->name('create-lead.data');
                Route::get('/create-lead/edit/{id}', [LeadController::class, 'edit'])->name('create-lead.edit');
                Route::post('/edit-lead/update', [LeadController::class, 'update'])->name('edit-lead.update');
                Route::get('/get-lead-details/{id}', [LeadController::class, 'getLeadDetails'])->name('get-lead-details');
                Route::get('/get-lead-data/{id}', [LeadController::class, 'getLeadData'])->name('get-lead-data');
                Route::get('/get-quotation-data/{id}', [LeadController::class, 'getQuotationData'])->name('get-quotation-data');
                Route::get('/send-brochure/{encId}', [LeadController::class, 'sendBrochure'])->name('send.brochure');

                Route::get('/quotation', [LeadController::class, 'quotation'])->name('quotation');
                Route::get('/create-quotation', [LeadController::class, 'addQuotation'])->name('create-quotation');
                Route::get('/quotation/data', [LeadController::class, 'quotationData'])->name('quotation.data');
                Route::post('/quotation/store', [LeadController::class, 'quotationStore'])->name('quotation.store');
                Route::get('/old-quote', [LeadController::class, 'oldQuoteView'])->name('old-quote.index');
                Route::get('/old-quote/data', [LeadController::class, 'oldQuoteData'])->name('old-quote.data');
                Route::get('/old-quote-history/{id}', [LeadController::class, 'oldQuoteHistoryView'])->name('old-quote-history.index');
                Route::get('/download-quotation/{encId}/{type}', [LeadController::class, 'downloadPdf'])->name('download.quotation');
                Route::post('/send-quotation-whatsapp/{encId}', [LeadController::class, 'sendQuotationWhatsapp'])->name('send.quotation.whatsapp');
                Route::get('/test-bhash-whatsapp', [LeadController::class, 'testBhashWhatsapp'])->name('test.bhash.whatsapp');
                Route::post('/cancel-lead/{encrypted_id}', [LeadController::class, 'cancelLead'])->name('lead.cancel');

                // test drive
                Route::get('/test-drive', [LeadController::class, 'testDriveView'])->name('test-drive');
                Route::post('/test-drive/store', [LeadController::class, 'TestDriveSave'])->name('test-drive.store');
                Route::get('/test-drive/chart-data', [LeadController::class, 'testDriveChartReportData'])->name('test-drive.chart-data');
                Route::get('/test-drive/data', [LeadController::class, 'testDriveReportData'])->name('test-drive.data');
                Route::get('/test-drive-details/data', [LeadController::class, 'testDriveDetailsData'])->name('test-drive-details.data');
                Route::get('/test-drive-details/{id}', [LeadController::class, 'testDriveDetails'])->name('test-drive-details.index');

                // follow-up
                Route::get('/followup/{id}', [FollowupController::class, 'index'])->name('followup.index');
                Route::post('/followup-history/store', [FollowupController::class, 'followupHistorystore'])->name('followup-history.store');
                Route::post('/followup-history/add-feedback', [FollowupController::class, 'followupHistoryAddFeedback'])->name('followup-history.addFeedback');
                Route::get('/followup-history/{id}', [FollowupController::class, 'followupHistoryView'])->name('followup-history.index');
                Route::get('/today-followup', [FollowupController::class, 'todayFollowupView'])->name('today-followup.index');
                Route::get('/today-followup/data', [FollowupController::class, 'todayFollowupData'])->name('today-followup.data');

                // Booking
                Route::get('/booking', [BookingController::class, 'index'])->name('booking');
                Route::get('/booking/data', [BookingController::class, 'getData'])->name('booking.data');
                Route::get('/create-booking', [BookingController::class, 'addBooking'])->name('create-booking');
                Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
                Route::get('/booking/edit/{id}', [BookingController::class, 'edit'])->name('booking.edit');
                Route::post('/booking/update', [BookingController::class, 'update'])->name('booking.update');
                Route::get('/get-booking-data/{id}', [BookingController::class, 'getBookingData'])->name('get-booking-data');
                Route::get('/get-booking-details/{id}', [BookingController::class, 'getBookingDetails'])->name('get-booking-details');
                Route::post('/booking/save-payment', [BookingController::class, 'savePayment'])->name('booking.save-payment');
                Route::get('/booking/payment-history', [BookingController::class, 'getPaymentHistory'])->name('booking.payment-history');
                Route::post('/booking/cancel/{id}', [BookingController::class, 'bookingCancel'])->name('booking.cancel');
                Route::get('/booking/payment/{id}', [BookingController::class, 'getPayment'])->name('booking.payment.get');
                Route::post('/booking/payment/update', [BookingController::class, 'updatePayment'])->name('booking.payment.update');
                Route::post('/booking/save-finance-payment', [BookingController::class, 'saveFinancePayment'])->name('booking.save-finance-payment');
                Route::post('/booking/payment-delete', [BookingController::class, 'deletePayment'])->name('booking.payment.delete');

                Route::get('/new-chassis-allot/{encryptedId}', [BookingController::class, 'newChassisAllot'])->name('new-chassis-allot');
                Route::post('/new-chassis-allot/store', [BookingController::class, 'newChassisAllotStore'])->name('new-chassis-allot.store');

                // lead booking Report
                Route::get('/lead-booking-report', [LeadController::class, 'leadBookingReport'])->name('lead-booking-report');
                Route::get('/lead-booking-report/data', [LeadController::class, 'leadBookingReportData'])->name('lead-booking-report.data');

                // booking refund
                Route::get('/booking-refund', [LeadController::class, 'bookingRefund'])->name('booking-refund');
                Route::get('/booking-refund/data', [LeadController::class, 'bookingRefundData'])->name('booking-refund.data');
                Route::post('/booking-refund/store', [PaymentController::class, 'bookingRefundSave'])->name('booking-refund.store');

                Route::get('/vehicle-delivery', [BookingController::class, 'chassisAllocation'])->name('chassis-allocation');
                Route::post('/chassis-allocation/data', [BookingController::class, 'chassisAllocationGetData'])->name('chassis-allocation.data');
                Route::get('/chassis-allocation/select', [BookingController::class, 'chassisAllocationSelect'])->name('chassis-allocation.select');
                Route::post('/chassis-allocation/store', [BookingController::class, 'chassisAllocationStore'])->name('chassis-allocation.store');
                Route::post('/vehicle-delivery/delete/{id}', [BookingController::class, 'vehicleDeliveryDelete'])->name('vehicle-delivery.delete');
                Route::get('/vehicle-delivery/view/{id}', [BookingController::class, 'vehicleDeliveryView'])->name('vehicle-delivery.view');

                Route::get('/chassis-approved-request', [BookingController::class, 'chassisApprovedRequest'])->name('chassis-approved-request');
                Route::get('/chassis-approved-request/data', [BookingController::class, 'chassisApprovedRequestData'])->name('chassis-approved-request.data');
                Route::get('/chassis-approved-request/details/{id}', [BookingController::class, 'chassisApprovedRequestDetails'])->name('chassis-approved-request.details');
                Route::post('/chassis-approved-request/update-status', [BookingController::class, 'updateRequestStatus'])->name('chassis-approved-request.update-status');

                Route::get('/delivery-print/{id}', [PrintController::class, 'deliveryPrint'])->name('delivery.print');
                Route::get('/invoice-print/{id}', [PrintController::class, 'invoicePrint'])->name('invoice.print');
                Route::get('/lead-booking-print/{id}', [PrintController::class, 'leadBookingPrint'])->name('lead-booking.print');
                Route::get('/vehicle-stock-transfer/print/{id}', [PrintController::class, 'stockTransferPrint'])->name('vehicle-stock-transfer.print');
                Route::get('/gate-pass-print/{id}', [PrintController::class, 'gatePassPrint'])->name('gate-pass.print');

                Route::get('/sales-register', [SalesRegisterController::class, 'index'])->name('sales-register');
                Route::get('/sales-register-data', [SalesRegisterController::class, 'getData'])->name('sales-register.data');

                // Sales
                Route::get('/sales-invoice', [SalesController::class, 'index'])->name('sales-invoice');
                Route::get('/sales-invoice/data', [SalesController::class, 'getData'])->name('sales-invoice.data');
                Route::get('/create-sales-invoice', [SalesController::class, 'addSalesInvoice'])->name('create-sales-invoice');
                Route::post('/sales-invoice/store', [SalesController::class, 'store'])->name('sales-invoice.store');

                Route::get('/direct-sales', [DirectsalesController::class, 'index'])->name('direct-sales');
                Route::get('/direct-sales/data', [DirectsalesController::class, 'getData'])->name('direct-sales.data');
                Route::get('/direct-sales-entry', [DirectsalesController::class, 'add'])->name('direct-sales-entry');
                Route::post('/direct-sales/store', [DirectsalesController::class, 'store'])->name('direct-sales.store');
                Route::get('/direct-sales/print/{encId}', [PrintController::class, 'directSalesPrint'])->name('direct-sales.print');

                Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');
                Route::get('/tracking/search', [TrackingController::class, 'search'])->name('tracking.search');
                Route::get('/tracking/{encId}', [TrackingController::class, 'show'])->name('tracking.show');

                // booking balance
                Route::get('/booking-balance', [PaymentController::class, 'bookingBalaceReport'])->name('booking-balance.index');
                Route::get('/booking-balance/data', [PaymentController::class, 'bookingBalaceData'])->name('booking-balance.data');
                Route::get('/booking-balance/payment-history/{id}', [PaymentController::class, 'bookingBalacePaymentHistory'])->name('booking-balance.payment-history');
                Route::get('/payment-register', [PaymentController::class, 'paymentRegister'])->name('payment-register');
                Route::get('/payment-register/data', [PaymentController::class, 'paymentRegisterData'])->name('payment-register.data');

                // day book
                Route::get('/day-book', [PaymentController::class, 'dayBookReport'])->name('day-book.index');
                Route::get('/day-book/data', [PaymentController::class, 'dayBookData'])->name('day-book.data');
                Route::get('/day-book/details', [PaymentController::class, 'dayBookDetail'])->name('day-book.details');
                Route::get('/day-book/details/data', [PaymentController::class, 'dayBookDetailData'])->name('day-book.details.data');

                // ladger report
                Route::get('/ladger-report', [LadgerController::class, 'index'])->name('ladger.index');
                Route::get('/ladger-report-data', [LadgerController::class, 'getData'])->name('ladger.data');
                Route::get('/ladger-details/{encrypted_id}', [LadgerController::class, 'details'])->name('ladger.details');
                Route::get('/ladger-details-report-data', [LadgerController::class, 'getDetailsData'])->name('ladger-details.data');

                // branch ladger report
                Route::get('/branch-ladger', [BranchLadgerController::class, 'index'])->name('branch-ladger.index');
                Route::get('/branch-ladger-data', [BranchLadgerController::class, 'getData'])->name('branch-ladger.data');
                Route::get('/branch-ladger-details/{encrypted_id}', [BranchLadgerController::class, 'details'])->name('branch-ladger.details');
                Route::get('/branch-ladger-details-data', [BranchLadgerController::class, 'getDetailsData'])->name('branch-ladger-details.data');

                Route::get('/dynemice-reports/chart-data', [ReportController::class, 'chartReportData'])->name('dynemice-reports.chart-data');
                Route::get('/enquiry-source-report-chart', [EnquirysourceController::class, 'leadReportChart'])->name('enquiry-source.report-chart');

                // gate pass In
                Route::get('/gate-pass', [GatepassController::class, 'index'])->name('gate-pass');
                Route::get('/gate-pass/data', [GatepassController::class, 'getData'])->name('gate-pass.data');
                Route::get('/gate-pass-entry', [GatepassController::class, 'add'])->name('gate-pass-entry');
                Route::get('/gate-pass/appointments', [GatepassController::class, 'appointmentList'])->name('gate-pass.appointments');
                Route::post('/gate-pass/store', [GatepassController::class, 'store'])->name('gate-pass.store');
                Route::post('/gate-pass/upload-image', [GatepassController::class, 'uploadImage'])->name('gate-pass.upload-image');
                Route::get('/gate-pass/download-image',  [GatepassController::class, 'downloadImage'])->name('gate-pass.download-image');
                Route::get('/gate-pass/{id}', [GatepassController::class, 'show'])->name('gate-pass.show');
                Route::get('/gate-pass/edit/{id}',    [GatepassController::class, 'edit'])->name('gate-pass.edit');
                Route::post('/gate-pass/update/{id}', [GatepassController::class, 'update'])->name('gate-pass.update');

                Route::get('/gate-pass-approval',               [GatepassController::class, 'approvalIndex'])->name('gate-pass-approval');
                Route::get('/gate-pass-approval/data',          [GatepassController::class, 'approvalData'])->name('gate-pass-approval.data');
                Route::post('/gate-pass-approval/update-status', [GatepassController::class, 'updateApprovalStatus'])->name('gate-pass-approval.update-status');

                // gate pass Out
                Route::get('/gate-pass-out', [GatepassController::class, 'gatePassOut'])->name('gate-pass-out');
                Route::get('/gate-pass-out/data', [GatepassController::class, 'getOutData'])->name('gate-pass-out.data');
                Route::get('/gate-pass-out/voices', [GatepassController::class, 'outVoices'])->name('gate-pass-out.voices');
                Route::get('/gate-pass-out-entry', [GatepassController::class, 'outAdd'])->name('gate-pass-out-entry');
                Route::post('/gate-pass-out/store', [GatepassController::class, 'outStore'])->name('gate-pass-out.store');

                // gate pass Estimate
                Route::get('/gate-pass/estimate/create/{id}', [GatepassEstimateController::class, 'create'])->name('gate-pass.estimate.create');
                Route::post('/gate-pass/estimate/store/{id}', [GatepassEstimateController::class, 'store'])->name('gate-pass.estimate.store');
                Route::get('/gate-pass/estimate/print/{id}',  [GatepassEstimateController::class, 'print'])->name('gate-pass.estimate.print');
                Route::get('gate-pass-estimate-spare-parts', [GatepassEstimateController::class, 'spareParts'])->name('gate-pass.estimate.spare-parts');

                // appointment
                Route::get('/appointment', [AppointmentController::class, 'index'])->name('appointment');
                Route::get('/appointment/data', [AppointmentController::class, 'getData'])->name('appointment.data');
                Route::get('/appointment-entry', [AppointmentController::class, 'add'])->name('appointment-entry');
                Route::post('/appointment/store', [AppointmentController::class, 'store'])->name('appointment.store');
                Route::get('/appointment/search-party', [AppointmentController::class, 'searchParty'])->name('appointment.search');

                // job-card
                Route::get('/job-card', [JobCardController::class, 'index'])->name('job-card');
                Route::get('/job-card/data', [JobCardController::class, 'getData'])->name('job-card.data');
                Route::get('/create-job-card', [JobCardController::class, 'add'])->name('create-job-card');
                Route::get('/job-card/search-party', [JobCardController::class, 'searchParty'])->name('job-card.search');
                Route::get('/job-card/all-parties', [JobCardController::class, 'getAllParty'])->name('job-card.all-parties');
                Route::post('/job-card/store', [JobCardController::class, 'store'])->name('job-card.store');
                Route::get('/job-card/gatepass-details', [JobCardController::class, 'gatePassDetails'])->name('job-card.gatepass-details');
                Route::get('job-card/customer-search', [JobCardController::class, 'customerSearch'])->name('job-card.customer-search');
                Route::get('job-card/customer-details', [JobCardController::class, 'customerDetails'])->name('job-card.customer-details');
                Route::get('/job-card/{id}', [JobCardController::class, 'show'])->name('job-card.show');
                Route::get('/job-card/pdf/{id}', [JobCardController::class, 'jobCardPDF'])->name('job-card.pdf');
                Route::get('/get-job-card-details{id}', [JobCardController::class, 'getJobCardDetails'])->name('get-job-card-details');
                Route::get('job-card/view/{id}',    [JobCardController::class, 'show'])->name('job-card.view');
                Route::get('job-card/edit/{id}',    [JobCardController::class, 'edit'])->name('job-card.edit');
                Route::post('job-card/update/{id}', [JobCardController::class, 'update'])->name('job-card.update');

                Route::prefix('job-card-solution')->group(function () {
                    Route::get('/',                    [JobCardSolutionController::class, 'index'])->name('job-card-solution');
                    Route::get('/data',                [JobCardSolutionController::class, 'getData'])->name('job-card-solution.data');
                    Route::get('/create',              [JobCardSolutionController::class, 'create'])->name('job-card-solution.create');
                    Route::post('/store',              [JobCardSolutionController::class, 'store'])->name('job-card-solution.store');
                    Route::get('/items',               [JobCardSolutionController::class, 'items'])->name('job-card-solution.items');
                    Route::get('/issued-items',        [JobCardSolutionController::class, 'issuedItems'])->name('job-card-solution.issued-items');
                    Route::get('/labours',             [JobCardSolutionController::class, 'labours'])->name('job-card-solution.labours');
                    Route::post('/labour/store',       [JobCardSolutionController::class, 'labourStore'])->name('job-card-solution.labour.store');
                    Route::get('/export/excel',        [JobCardSolutionController::class, 'exportExcel'])->name('job-card-solution.export.excel');
                    Route::get('/export/pdf',          [JobCardSolutionController::class, 'exportPdf'])->name('job-card-solution.export.pdf');
                    Route::get('/details/{id}',        [JobCardSolutionController::class, 'details'])->name('job-card-solution.details');
                });

                // spare part item
                Route::get('/spare-part-item', [SparepartitemController::class, 'index'])->name('spare-part-item');
                Route::get('/spare-part-item/data', [SparepartitemController::class, 'getData'])->name('spare-part-item.data');
                Route::post('/spare-part-item/store', [SparepartitemController::class, 'store'])->name('spare-part-item.store');
                Route::get('/spare-part-item/edit/{id}', [SparepartitemController::class, 'edit'])->name('spare-part-item.edit');
                Route::post('/spare-part-item/update/{id}', [SparepartitemController::class, 'update'])->name('spare-part-item.update');
                Route::delete('/spare-part-item/delete/{id}', [SparepartitemController::class, 'destroy'])->name('spare-part-item.delete');
                Route::get('/spare-part-item/list', [SparepartitemController::class, 'sparePartItemList'])->name('spare-part-item.list');
                Route::get('/spare-part-item/get-items', [SparepartitemController::class, 'getItems'])->name('spare-part-item-get');
                Route::get('spare-part-item/get-by-barcode/{barcode}', [SparepartitemController::class, 'getItemByBarcode'])->name('spare-part-item.get-by-barcode');

                // ---- Barcode routes ----
                Route::get('/spare-part-item/generate-barcode', [SparepartitemController::class, 'getNextBarcode'])->name('spare-part-item.generate-barcode');
                Route::post('/spare-part-item/set-barcode/{id}', [SparepartitemController::class, 'setBarcode'])->name('spare-part-item.set-barcode');
                Route::post('/spare-part-item/auto-generate-barcode/{id}', [SparepartitemController::class, 'autoGenerateBarcode'])->name('spare-part-item.auto-generate-barcode');
                Route::post('/spare-part-item/bulk-generate-barcode', [SparepartitemController::class, 'bulkAutoGenerateBarcode'])->name('spare-part-item.bulk-generate-barcode');
                Route::get('/spare-part-item/barcode/{barcode}', [SparepartitemController::class, 'getItemByBarcode'])->name('spare-part-item.get-by-barcode');
                Route::get('/spare-part-item/barcode-manager', [SparepartitemController::class, 'barcodeManagerIndex'])->name('spare-part-item.barcode-manager');
                Route::get('/spare-part-item/barcode-manager/data', [SparepartitemController::class, 'barcodeManagerData'])->name('spare-part-item.barcode-manager-data');

                // spare-part purchase order
                Route::get('/spare-part-purchase-order', [SparepartPurchaseOrderController::class, 'index'])->name('spare-part-purchase-order');
                Route::get('/spare-part-purchase-order/data', [SparepartPurchaseOrderController::class, 'getData'])->name('spare-part-purchase-order.data');
                Route::get('/spare-part-purchase-order-add', [SparepartPurchaseOrderController::class, 'add'])->name('spare-part-purchase-order-add');
                Route::post('/spare-part-purchase-order/store', [SparepartPurchaseOrderController::class, 'store'])->name('spare-part-purchase-order.store');
                Route::get('/spare-part-purchase-order-edit/{id}', [SparepartPurchaseOrderController::class, 'edit'])->name('spare-part-purchase-order-edit');
                Route::post('/spare-part-purchase-order/update', [SparepartPurchaseOrderController::class, 'update'])->name('spare-part-purchase-order.update');
                Route::get('/spare-part-purchase-order/get-data', [SparepartPurchaseOrderController::class, 'orderData'])->name('spare-part-purchase-order.get-data');
                Route::get('/spare-part-purchase-order/details/{encryptedId}', [SparepartPurchaseOrderController::class, 'details'])->name('spare-part-purchase-order.details');

                // spare-part purchase
                Route::get('/purchase-spare-part-register', [SparepartpurchaseController::class, 'index'])->name('purchase-spare-part-register');
                Route::get('/spare-part-purchase-entry', [SparepartpurchaseController::class, 'add'])->name('spare-part-purchase-entry');
                Route::post('/spare-part-purchase-entry/store', [SparepartpurchaseController::class, 'store'])->name('spare-part-purchase-entry.store');
                Route::get('/purchase-spare-part-register/data', [SparepartpurchaseController::class, 'getData'])->name('purchase-spare-part-register.data');
                Route::get('/spare-part-purchase-item/{id}', [SparepartpurchaseController::class, 'purchaseItemView'])->name('spare-part-purchase-item.view');
                Route::post('/spare-part-purchase/transport/update', [SparepartpurchaseController::class, 'updateTransportDetails'])->name('spare-part-purchase.transport.update');
                Route::post('/spare-part-purchase-item/update/{id}', [SparepartpurchaseController::class, 'purchaseDetailsUpdate'])->name('spare-part-purchase-item.update');
                Route::post('/spare-part-purchase/gst-portal-update', [SparepartpurchaseController::class, 'updateGstPortalSubmission'])->name('spare-part-purchase.gst-portal-update');
                Route::get('/spare-part-item/check-code/{id}/{code}', [SparepartpurchaseController::class, 'checkCode']);
                Route::get('/spare-part-stock-report', [SparepartpurchaseController::class, 'sparePartStockReport'])->name('spare-part-stock-report');
                Route::get('/spare-part-stock-report/data', [SparepartpurchaseController::class, 'sparePartStockReportData'])->name('spare-part-stock-report.data');
                Route::get('/spare-part-stock-report-details/data', [SparepartpurchaseController::class, 'sparePartStockReportDetailsData'])->name('spare-part-stock-report-details.data');
                Route::get('/spare-part-stock-report-details/{id}', [SparepartpurchaseController::class, 'sparePartItemDetails'])->name('spare-part-stock-report-details');
                Route::get('/spare-part-stock-report/variants/{id}', [SparepartpurchaseController::class, 'sparePartItemVariants'])->name('spare-part-stock-report.variants');

                Route::get('/spare-part-purchase-edit/{id}', [SparepartpurchaseController::class, 'edit'])->name('spare-part-purchase.edit');
                Route::post('/spare-part-purchase-update', [SparepartpurchaseController::class, 'update'])->name('spare-part-purchase.update');

                // spare-part sales
                Route::get('/spare-part/sales-register', [SparepartsalesController::class, 'index'])->name('spare-part.sales-register');
                Route::get('/spare-part/sales-register/data', [SparepartsalesController::class, 'getData'])->name('spare-part.sales-register.data');
                Route::get('/spare-part/sales-entry', [SparepartsalesController::class, 'add'])->name('spare-part.sales-entry');
                Route::post('/spare-part/sales-entry/store', [SparepartsalesController::class, 'store'])->name('spare-part.sales-entry.store');
                Route::post('/spare-part/sales-entry-pos/store', [SparepartsalesController::class, 'storePOS'])->name('spare-part.sales-entry-pos.store');
                Route::get('spare-part/sales-entry/view/{encryptedId}', [SparepartsalesController::class, 'view'])->name('spare-part.sales-entry.view');
                Route::get('/spare-part/sales-register/print/{encryptedId}', [SparepartsalesController::class, 'print'])->name('spare-part.sales-register.print');
                Route::get('/spare-part/sales-entry-pos', [SparepartsalesController::class, 'addPos'])->name('spare-part.sales-entry-pos');

                // RTO
                Route::get('/rto-vehicle-delivery', [RTOController::class, 'index'])->name('rto-vehicle-delivery');
                Route::get('/rto-vehicle-delivery/data', [RTOController::class, 'getData'])->name('rto-vehicle-delivery.data');
                Route::post('/rto-document-add/store', [RTOController::class, 'rtoDocumentAdd'])->name('rto-document-add.store');

                Route::get('/rto-register', [RTOController::class, 'rtoRegister'])->name('rto-register');
                Route::post('/rto-register/data', [RTOController::class, 'rtoRegisterGetData'])->name('rto-register.data');

                Route::get('/scheme-register', [SchemeController::class, 'schemeRegister'])->name('scheme-register');
                Route::get('/scheme-register/chart-data', [SchemeController::class, 'schemeRegisterChart'])->name('scheme-register.chart-data');
                Route::get('/scheme-register/data', [SchemeController::class, 'schemeRegisterData'])->name('scheme-register.data');

                Route::get('/scheme-register-models/{encScheme}', [SchemeController::class, 'schemeRegisterModels'])->name('scheme-register-models');
                Route::get('/scheme-register-models-data', [SchemeController::class, 'schemeRegisterModelsData'])->name('scheme-register-models.data');

                Route::get('/scheme-register-details/{encScheme}/{encColour}', [SchemeController::class, 'schemeRegisterDetails'])->name('scheme-register-details');
                Route::get('/scheme-register-details-data', [SchemeController::class, 'schemeRegisterDetailsData'])->name('scheme-register-details.data');

                Route::get('/finance-register', [FinanceRegisterController::class, 'index'])->name('finance-register');
                Route::get('/finance-register/chart-data', [FinanceRegisterController::class, 'chartData'])->name('finance-register.chart-data');
                Route::get('/finance-register/data', [FinanceRegisterController::class, 'data'])->name('finance-register.data');

                Route::get('/finance-register-models/{encScheme}', [FinanceRegisterController::class, 'models'])->name('finance-register-models');
                Route::get('/finance-register-models-data', [FinanceRegisterController::class, 'modelsData'])->name('finance-register-models.data');

                Route::get('/finance-register-details/{encScheme}/{encColour}', [FinanceRegisterController::class, 'details'])->name('finance-register-details');
                Route::get('/finance-register-details-data', [FinanceRegisterController::class, 'detailsData'])->name('finance-register-details.data');

                Route::get('/source-wise-lead', [SourceWiseLeadController::class, 'index'])->name('source-wise-lead');
                Route::get('/source-wise-lead/chart-data', [SourceWiseLeadController::class, 'chartData'])->name('source-wise-lead.chart-data');
                Route::get('/source-wise-lead/data', [SourceWiseLeadController::class, 'data'])->name('source-wise-lead.data');

                Route::get('/source-wise-lead-models/{encSource}', [SourceWiseLeadController::class, 'models'])->name('source-wise-lead-models');
                Route::get('/source-wise-lead-models-data', [SourceWiseLeadController::class, 'modelsData'])->name('source-wise-lead-models.data');

                Route::get('/source-wise-lead-details/{encSource}/{encColour}', [SourceWiseLeadController::class, 'details'])->name('source-wise-lead-details');
                Route::get('/source-wise-lead-details-data', [SourceWiseLeadController::class, 'detailsData'])->name('source-wise-lead-details.data');

                // event
                Route::get('/event', [EventController::class, 'index'])->name('event.index');
                Route::get('/event/data', [EventController::class, 'getData'])->name('event.data');
                Route::post('/event/store', [EventController::class, 'store'])->name('event.store');
                Route::get('/event/edit/{id}', [EventController::class, 'edit'])->name('event.edit');
                Route::post('/event/update/{id}', [EventController::class, 'update'])->name('event.update');
                Route::delete('/event/delete/{id}', [EventController::class, 'destroy'])->name('event.delete');
                Route::get('/event-register', [EventController::class, 'eventRegister'])->name('event-register');
                Route::get('/event-register-details/{encrypted_id}', [EventController::class, 'eventRegisterDetails'])->name('event-register.details');
                Route::get('/event-lead/data', [EventController::class, 'eventLeadGetData'])->name('event-lead.data');
                Route::get('/event-expanse/data', [EventController::class, 'eventExpanseGetData'])->name('event-expanse.data');
                Route::get('/event/photos/data', [EventController::class, 'eventPhotosData'])->name('event.photos.data');
                Route::get('event/video/data', [EventController::class, 'eventVideoData'])->name('event.video.data');

                Route::controller(CustomerDataController::class)->prefix('customer-data')->group(function () {
                    Route::get('/', 'index')->name('customer-data');
                    Route::post('/data', 'getData')->name('customer-data.data');
                    Route::get('/demo', 'demo')->name('customer-data.demo');
                    Route::get('/export', 'export')->name('customer-data.export');
                    Route::post('/import', 'import')->name('customer-data.import');
                    Route::delete('/{encryptedId}', 'destroy')->name('customer-data.destroy');
                });

                Route::prefix('job-card-close')->group(function () {
                    Route::get('/',             [JobCardCloseController::class, 'index'])->name('job-card-close');
                    Route::get('/data',         [JobCardCloseController::class, 'getData'])->name('job-card-close.data');
                    Route::get('/create',       [JobCardCloseController::class, 'create'])->name('job-card-close.create');
                    Route::get('/details/{id}', [JobCardCloseController::class, 'details'])->name('job-card-close.details');
                    Route::get('/view/{enc}',   [JobCardCloseController::class, 'show'])->name('job-card-close.show');
                    Route::post('/store',       [JobCardCloseController::class, 'store'])->name('job-card-close.store');
                });

                Route::prefix('job-card-invoice')->group(function () {
                    Route::get('/',             [JobCardInvoiceController::class, 'index'])->name('job-card-invoice');
                    Route::get('/data',         [JobCardInvoiceController::class, 'getData'])->name('job-card-invoice.data');
                    Route::get('/create',       [JobCardInvoiceController::class, 'create'])->name('job-card-invoice.create');
                    Route::get('/details/{id}', [JobCardInvoiceController::class, 'details'])->name('job-card-invoice.details');
                    Route::get('/view/{enc}',   [JobCardInvoiceController::class, 'show'])->name('job-card-invoice.show');
                    Route::post('/store',       [JobCardInvoiceController::class, 'store'])->name('job-card-invoice.store');
                    Route::get('/print/{enc}', [JobCardInvoiceController::class, 'print'])->name('job-card-invoice.print');
                });

                Route::prefix('marketing')->name('marketing.')->group(function () {
                    Route::get('/',                             [MarketingController::class, 'index'])->name('index');
                    Route::get('/templates',                    [MarketingController::class, 'list'])->name('templates.list');
                    Route::post('/templates',                   [MarketingController::class, 'store'])->name('templates.store');
                    Route::put('/templates/{id}',               [MarketingController::class, 'update'])->name('templates.update');
                    Route::delete('/templates/{id}',            [MarketingController::class, 'destroy'])->name('templates.destroy');
                    Route::post('/templates/{id}/download',     [MarketingController::class, 'incrementDownload'])->name('templates.download');
                });
            });
        });
    });
});
Route::get('/login-art/{slot}/{hash}', [\App\LoginPage::class, 'image'])
    ->where('slot', 'logo|background|otp|car|gif|company|role_(?:banner|admin|sales|service|spare|account)')->where('hash', '[a-f0-9]{64}')->name('login.art');
