<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Branch\LoginController;
use App\Http\Controllers\Branch\UsercompanyController;
use App\Http\Controllers\Branch\DashboardController;
use App\Http\Controllers\AjaxLocationController;
use App\Http\Controllers\Branch\AppointmentController;
use App\Http\Controllers\CompetitorModelController;
use App\Http\Controllers\Branch\BankerController;
use App\Http\Controllers\Branch\BookingController;
use App\Http\Controllers\Branch\BrokerController;
use App\Http\Controllers\Branch\CategoryController;
use App\Http\Controllers\Branch\ColourController;
use App\Http\Controllers\Branch\ComplaintController;
use App\Http\Controllers\Branch\CustomerVoiceController;
use App\Http\Controllers\Branch\EmployeeController;
use App\Http\Controllers\Branch\EnquirysourceController;
use App\Http\Controllers\Branch\EnquirytypeController;
use App\Http\Controllers\Branch\ExchangebonusController;
use App\Http\Controllers\Branch\FinanceController;
use App\Http\Controllers\Branch\FollowupController;
use App\Http\Controllers\Branch\LeadController;
use App\Http\Controllers\Branch\ModelController;
use App\Http\Controllers\Branch\ProfessionController;
use App\Http\Controllers\Branch\SchemeController;
use App\Http\Controllers\Branch\SchemetypeController;
use App\Http\Controllers\Branch\FinanceSchemeController;
use App\Http\Controllers\Branch\GatepassController;
use App\Http\Controllers\Branch\JobCardController;
use App\Http\Controllers\Branch\LabourCodeController;
use App\Http\Controllers\Branch\LadgerController;
use App\Http\Controllers\Branch\PartsCodeController;
use App\Http\Controllers\Branch\ServiceController;
use App\Http\Controllers\Branch\UseraccountController;
use App\Http\Controllers\Branch\VariantController;
use App\Http\Controllers\Branch\VariantPriceController;
use App\Http\Controllers\Branch\VehiclegroupController;
use App\Http\Controllers\Branch\VehicleitemController;
use App\Http\Controllers\Branch\VehicleStockVerifyController;
use App\Http\Controllers\Branch\StockController;
use App\Http\Controllers\Branch\PaymentController;
use App\Http\Controllers\Branch\ProfileController;
use App\Http\Controllers\Branch\SubDealerVariantPriceController;
use App\Http\Controllers\Branch\ReportController;
use App\Http\Controllers\Branch\SolutionController;
use App\Http\Controllers\Branch\SparepartitemController;
use App\Http\Controllers\Branch\SparepartpurchaseController;
use App\Http\Controllers\Branch\SparepartPurchaseOrderController;
use App\Http\Controllers\Branch\SparepartsalesController;
use App\Http\Controllers\Branch\VehicleStockTransferController as BranchVehicleStockTransferController;

use App\Http\Controllers\Employee\PrintController;
use App\Http\Controllers\VehiclePurchaseController;
use App\Http\Controllers\VehicleStockTransferController;

/*
|--------------------------------------------------------------------------
| Branch Login (NO middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('branch')->group(function () {

    Route::get('/', [LoginController::class, 'showSigninForm'])
        ->name('branch.login');

    Route::get('/login', [LoginController::class, 'showSigninForm']);

    Route::post('/login', [LoginController::class, 'signin'])
        ->name('branch.login.submit');

    Route::get('/logout', [LoginController::class, 'logout'])
        ->name('branch.logout');
});

/*
|--------------------------------------------------------------------------
| Branch Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware([
    'branch.auth',
    \App\Http\Middleware\EnsureBranchLoggedIn::class,
])->group(function () {

    // AJAX endpoints (GET)
    Route::get('/branch/api/states/{countryId}', [AjaxLocationController::class, 'states'])->name('branch.api.states');
    Route::get('/branch/api/cities/{stateId}', [AjaxLocationController::class, 'cities'])->name('branch.api.cities');
    Route::get('/branch/api/group', [AjaxLocationController::class, 'group'])->name('branch.api.group');

    // select company
    Route::get('/branch/select-company', [UsercompanyController::class, 'selectCompany'])->name('branch.select-company');
    Route::post('/branch/select-year', [UsercompanyController::class, 'selectYear'])->name('branch.select-year');

    Route::middleware([\App\Http\Middleware\EnsureCompanySelected::class])->group(function () {

        // select role
        Route::get('/branch/select-role', [UsercompanyController::class, 'selectRole'])->name('branch.select-role');
        Route::post('/branch/set-role', [UsercompanyController::class, 'setRole'])->name('branch.set-role');

        Route::middleware(['role.selected'])->group(function () {

            Route::view('/branch-comming-soon', 'branch.branch_comming_soon')->name('branch.comming-soon');

            Route::prefix('branch')
            ->name('branch.')
            ->group(function () {

                Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
                Route::get('/dashboard-count', [DashboardController::class, 'dashboardCount'])->name('dashboard-count');
                Route::get('/dashboard-follow-up', [DashboardController::class, 'followUpReport'])->name('dashboard-follow-up');

                Route::get('/branch-wise-inventory', [StockController::class, 'branchWiseInventory'])->name('branch-wise-inventory');
                Route::get('/stock/branch-wise-inventory-data', [StockController::class, 'branchWiseInventoryData'])->name('stock.branchWiseInventoryData');
                Route::get('stock/branch-wise-inventory/detail', [StockController::class, 'branchWiseInventoryDetail'])->name('stock.branchWiseInventoryDetail');

                // profile
                Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
                Route::post('/profile-update', [ProfileController::class, 'update'])->name('profile.update');
                Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');

                // Category
                Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
                Route::get('/category/data', [CategoryController::class, 'getData'])->name('category.data');

                // Model
                Route::get('/model', [ModelController::class, 'index'])->name('model.index');
                Route::get('/model/data', [ModelController::class, 'getData'])->name('model.data');
                Route::get('/model/list', [ModelController::class, 'modelsList'])->name('model.list');

                // variant
                Route::get('/variant', [VariantController::class, 'index'])->name('variant.index');
                Route::get('/variant/data', [VariantController::class, 'getData'])->name('variant.data');
                Route::get('/variant/list', [VariantController::class, 'variantList'])->name('variant.list');
                Route::get('/variant-details', [VariantController::class, 'getVariantDetails'])->name('variant.details');
                Route::get('/variant/accessories', [VariantController::class, 'getVariantAccessories'])->name('variant.accessories');

                // variant price
                Route::get('/variant-price', [VariantPriceController::class, 'index'])->name('variant-price.index');
                Route::get('/variant-price/data', [VariantPriceController::class, 'getData'])->name('variant-price.data');

                // sub dealer variant price
                Route::get('/sub-dealer-variant-price', [SubDealerVariantPriceController::class, 'index'])->name('sub-dealer-variant-price.index');
                Route::get('/sub-dealer-variant-price/data', [SubDealerVariantPriceController::class, 'getData'])->name('sub-dealer-variant-price.data');

                // Colour
                Route::get('/colour', [ColourController::class, 'index'])->name('colour.index');
                Route::get('/colour/data', [ColourController::class, 'getData'])->name('colour.data');
                Route::get('/colour/list', [ColourController::class, 'colourList'])->name('colour.list');

                // Group
                Route::get('vehicle-group', [VehiclegroupController::class, 'index'])->name('vehicle-group.index');
                Route::get('/vehicle-group/data', [VehiclegroupController::class, 'getData'])->name('vehicle-group.data');

                // scheme tpye
                Route::get('/scheme-type', [SchemetypeController::class, 'index'])->name('scheme-type.index');
                Route::get('/scheme-type/data', [SchemetypeController::class, 'getData'])->name('scheme-type.data');

                // scheme
                Route::get('/scheme', [SchemeController::class, 'index'])->name('scheme.index');
                Route::get('/scheme/data', [SchemeController::class, 'getData'])->name('scheme.data');
                Route::get('/scheme/list', [SchemeController::class, 'list'])->name('scheme.list');

                // finance scheme
                Route::get('/finance-scheme', [FinanceSchemeController::class, 'index'])->name('finance-scheme.index');
                Route::get('/finance-scheme/data', [FinanceSchemeController::class, 'getData'])->name('finance-scheme.data');
                Route::get('/get-finance-scheme/{id}', [FinanceSchemeController::class, 'getFinanceSchemeData'])->name('get-finance-scheme');
                Route::get('/finance-scheme/list', [FinanceSchemeController::class, 'financeSchemeList'])->name('finance-scheme.list');

                // exchange-bonus
                Route::get('/exchange-bonus', [ExchangebonusController::class, 'index'])->name('exchange-bonus.index');
                Route::get('/exchange-bonus/data', [ExchangebonusController::class, 'getData'])->name('exchange-bonus.data');

                // enquiry type
                Route::get('/enquiry-type', [EnquirytypeController::class, 'index'])->name('enquiry-type.index');
                Route::get('/enquiry-type/data', [EnquirytypeController::class, 'getData'])->name('enquiry-type.data');

                // enquiry source
                Route::get('/enquiry-source', [EnquirysourceController::class, 'index'])->name('enquiry-source.index');
                Route::get('/enquiry-source/data', [EnquirysourceController::class, 'getData'])->name('enquiry-source.data');

                // profession
                Route::get('/profession', [ProfessionController::class, 'index'])->name('profession.index');
                Route::get('/profession/data', [ProfessionController::class, 'getData'])->name('profession.data');

                // banker
                Route::get('/banker', [BankerController::class, 'index'])->name('banker.index');
                Route::get('/banker/data', [BankerController::class, 'getData'])->name('banker.data');

                // finance
                Route::get('/create-finance', [FinanceController::class, 'index'])->name('create-finance.index');
                Route::get('/create-finance/data', [FinanceController::class, 'getData'])->name('create-finance.data');
                Route::get('/create-finance/list', [FinanceController::class, 'financeList'])->name('create-finance.list');

                // broker
                Route::get('/create-broker', [BrokerController::class, 'index'])->name('create-broker');
                Route::get('/create-broker/data', [BrokerController::class, 'getData'])->name('create-broker.data');
                Route::get('/create-broker/list', [BrokerController::class, 'brokerList'])->name('create-broker.list');

                // Service
                Route::get('/service', [ServiceController::class, 'index'])->name('service.index');
                Route::get('/service/data', [ServiceController::class, 'getData'])->name('service.data');
                Route::get('/service/by-model/{modelId}', [ServiceController::class, 'byModel'])->name('service.byModel');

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
                Route::post('/create-item/vehicle-item-price-history', [VehicleitemController::class, 'getPurchasePriceHistory'])->name('vehicle-item-price-history');

                // stock verify
                Route::get('/vehicle-stock-verify', [VehicleStockVerifyController::class, 'index'])->name('vehicle-stock-verify');
                Route::get('/vehicle-stock-verify/data', [VehicleStockVerifyController::class, 'getData'])->name('vehicle-stock-verify.data');
                Route::get('/vehicle-stock-verify-item/{id}', [VehicleStockVerifyController::class, 'itemView'])->name('vehicle-stock-verify-item.view');
                Route::post('/vehicle-stock-verify/status/{encrypted_id}', [VehicleStockVerifyController::class, 'stockVerify'])->name('vehicle-stock-verify.status');
                Route::get('/vehicle-stock-verify/images/{id}', [VehicleStockVerifyController::class, 'getItemImages'])->name('vehicle-stock-verify.images');
                Route::get('/vehicle-stock-verify/detail/{id}', [VehicleStockVerifyController::class, 'getDetail'])->name('vehicle-stock-verify.detail');

                // stock
                Route::get('/vehicle-stock-register', [StockController::class, 'index'])->name('vehicle-stock-register');
                Route::get('/vehicle-stock-register/data', [StockController::class, 'getData'])->name('vehicle-stock-register.data');
                Route::post('/vehicle-stock/update-status/{id}', [StockController::class, 'updateStatus'])->name('vehicle-stock.update-status');

                // vehicle ledger
                Route::get('/vehicle-ledger', [StockController::class, 'vehicleLedger'])->name('vehicle-ledger');
                Route::get('/vehicle-ledger/data', [StockController::class, 'vehicleLedgerData'])->name('vehicle-ledger.data');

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
                Route::get('/create-account/bank-account-list/{type}', [UseraccountController::class, 'getBankAccountList'])->name('create-account.bank-account-list');
                Route::get('/create-account/cash-account-list/{type}', [UseraccountController::class, 'getCashAccountList'])->name('create-account.cash-account-list');
                Route::get('/create-account/customer-list', [UseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
                Route::get('/create-account/supplier-list', [UseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');
                Route::get('/create-account/sales-list', [UseraccountController::class, 'getSalesAccountList'])->name('create-account.sales-list');
                Route::get('/create-account/account-list', [UseraccountController::class, 'getAccountList'])->name('create-account.account-list');

                // employee
                Route::get('/create-employee', [EmployeeController::class, 'index'])->name('create-employee.index');
                Route::get('/create-employee/data', [EmployeeController::class, 'getData'])->name('create-employee.data');
                Route::post('/create-employee/store', [EmployeeController::class, 'store'])->name('create-employee.store');
                Route::get('/create-employee/edit/{id}', [EmployeeController::class, 'edit'])->name('create-employee.edit');
                Route::post('/create-employee/update/{id}', [EmployeeController::class, 'update'])->name('create-employee.update');
                Route::get('/role/get-department-list/{departmentType}', [EmployeeController::class, 'getDepartmentRoleList'])->name('role.get-department-list');

                // competitor-model
                Route::get('/competitor-model/list', [CompetitorModelController::class, 'employeeList'])->name('competitor-model.list');
                Route::post('/competitor-model/store', [CompetitorModelController::class, 'employeeStore'])->name('competitor-model.store');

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
                Route::post('/booking/save-payment', [BookingController::class, 'savePayment'])->name('booking.save-payment');
                Route::get('/booking/payment-history', [BookingController::class, 'getPaymentHistory'])->name('booking.payment-history');
                Route::get('/booking/payment/{id}', [BookingController::class, 'getPayment'])->name('booking.payment.get');
                Route::post('/booking/payment/update', [BookingController::class, 'updatePayment'])->name('booking.payment.update');
                Route::post('/booking/save-finance-payment', [BookingController::class, 'saveFinancePayment'])->name('booking.save-finance-payment');
                Route::post('/booking/payment-delete', [BookingController::class, 'deletePayment'])->name('booking.payment.delete');

                Route::get('/new-chassis-allot/{encryptedId}', [BookingController::class, 'newChassisAllot'])->name('new-chassis-allot');
                Route::post('/new-chassis-allot/store', [BookingController::class, 'newChassisAllotStore'])->name('new-chassis-allot.store');

                Route::get('/vehicle-delivery', [BookingController::class, 'chassisAllocation'])->name('chassis-allocation');
                Route::post('/chassis-allocation/data', [BookingController::class, 'chassisAllocationGetData'])->name('chassis-allocation.data');
                Route::get('/chassis-allocation/select', [BookingController::class, 'chassisAllocationSelect'])->name('chassis-allocation.select');
                Route::post('/chassis-allocation/store', [BookingController::class, 'chassisAllocationStore'])->name('chassis-allocation.store');
                Route::delete('/chassis-allocation/delete/{id}', [BookingController::class, 'chassisAllocationDestroy'])->name('chassis-allocation.delete');
                Route::get('/vehicle-delivery/view/{id}', [BookingController::class, 'vehicleDeliveryView'])->name('vehicle-delivery.view');

                Route::get('/chassis-approved-request', [BookingController::class, 'chassisApprovedRequest'])->name('chassis-approved-request');
                Route::get('/chassis-approved-request/data', [BookingController::class, 'chassisApprovedRequestData'])->name('chassis-approved-request.data');
                Route::get('/chassis-approved-request/details/{id}', [BookingController::class, 'chassisApprovedRequestDetails'])->name('chassis-approved-request.details');
                Route::post('/chassis-approved-request/update-status', [BookingController::class, 'updateRequestStatus'])->name('chassis-approved-request.update-status');

                Route::get('/delivery-print/{id}', [PrintController::class, 'deliveryPrint'])->name('delivery.print');
                Route::get('/gate-pass-print/{id}', [PrintController::class, 'gatePassPrint'])->name('gate-pass.print');

                // booking balance
                Route::get('/booking-balance', [PaymentController::class, 'bookingBalaceReport'])->name('booking-balance.index');
                Route::get('/booking-balance/data', [PaymentController::class, 'bookingBalaceData'])->name('booking-balance.data');
                Route::get('/booking-balance/payment-history/{id}', [PaymentController::class, 'bookingBalacePaymentHistory'])->name('booking-balance.payment-history');
                Route::get('/payment-register', [PaymentController::class, 'paymentRegister'])->name('payment-register');
                Route::get('/payment-register/data', [PaymentController::class, 'paymentRegisterData'])->name('payment-register.data');

                Route::get('/booking-refund', [LeadController::class, 'bookingRefund'])->name('booking-refund');
                Route::get('/booking-refund/data', [LeadController::class, 'bookingRefundData'])->name('booking-refund.data');
                Route::post('/booking-refund/store', [PaymentController::class, 'bookingRefundSave'])->name('booking-refund.store');

                 // ladger report
                Route::get('/ladger-report', [LadgerController::class, 'index'])->name('ladger.index');
                Route::get('/ladger-report-data', [LadgerController::class, 'getData'])->name('ladger.data');
                Route::get('/ladger-details/{encrypted_id}', [LadgerController::class, 'details'])->name('ladger.details');
                Route::get('/ladger-details-report-data', [LadgerController::class, 'getDetailsData'])->name('ladger-details.data');

                // stock transfer
                Route::get('/vehicle-stock-transfer', [BranchVehicleStockTransferController::class, 'index'])->name('vehicle-stock-transfer');
                Route::get('/vehicle-stock-transfer/data', [BranchVehicleStockTransferController::class, 'getData'])->name('vehicle-stock-transfer.data');
                Route::get('/vehicle-stock-transfer-entry', [BranchVehicleStockTransferController::class, 'add'])->name('vehicle-stock-transfer-entry');
                Route::post('/vehicle-stock-transfer/store', [BranchVehicleStockTransferController::class, 'store'])->name('vehicle-stock-transfer.store');
                Route::get('/vehicle-stock-transfer/items/{id}', [BranchVehicleStockTransferController::class, 'getItems'])->name('vehicle-stock-transfer.items');
                Route::get('/vehicle-stock-transfer/view/{id}', [BranchVehicleStockTransferController::class, 'show'])->name('vehicle-stock-transfer.show');
                Route::post('/vehicle-stock-transfer/verify-item/{encId}', [BranchVehicleStockTransferController::class, 'verifyItem'])->name('vehicle-stock-transfer.verify-item');
                Route::get('vehicle-stock-transfer/sub-dealer-variant-data/{purchasedetailsId}',[BranchVehicleStockTransferController::class, 'getSubDealerVariantData'])->name('vehicle-stock-transfer.sub_dealer_variant_data');
                Route::get('/vehicle-stock-transfer/sub-dealer-price-dates/{purchasedetailsId}', [BranchVehicleStockTransferController::class, 'getSubDealerPriceDates'])->name('vehicle-stock-transfer.sub-dealer-price-dates');
                Route::get('/vehicle-stock-transfer/edit/{id}', [BranchVehicleStockTransferController::class, 'edit'])->name('vehicle-stock-transfer.edit');
                Route::post('/vehicle-stock-transfer/update/{id}', [BranchVehicleStockTransferController::class, 'update'])->name('vehicle-stock-transfer.update');
                Route::get('vehicle-stock-transfer/party-info/{toId}', [BranchVehicleStockTransferController::class, 'partyInfo']);

                Route::get('/vehicle-stock-transfer/print/{id}', [PrintController::class, 'stockTransferPrint'])->name('vehicle-stock-transfer.print');

                Route::get('/get-vehicle-stock-transfer/{id}', [VehicleStockTransferController::class, 'getStockTransferDetails'])->name('get-vehicle-stock-transfer');
                Route::post('/purchase/check-duplicate-chassis-battery', [VehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('vehicle-purchase-item/view/{id}', [VehiclePurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');
                
                // payment
                Route::get('/payment', [PaymentController::class, 'paymentView'])->name('payment.index');
                Route::get('/payment/data', [PaymentController::class, 'paymentData'])->name('payment.data');
                Route::post('/payment/store', [PaymentController::class, 'paymentSave'])->name('payment.store');
                Route::get('/payment-purchase-bills', [PaymentController::class, 'purchaseBillList'])->name('payment.purchase-bills');
                Route::get('/payment/edit-data/{id}', [PaymentController::class, 'paymentEditData'])->name('payment.edit-data');
                Route::post('/payment/update/{id}',   [PaymentController::class, 'paymentUpdate'])->name('payment.update');
                Route::post('/payment/delete/{id}',   [PaymentController::class, 'paymentDelete'])->name('payment.delete');

                // receipt
                Route::get('/receipt', [PaymentController::class, 'receiptView'])->name('receipt.index');
                Route::get('/receipt/data', [PaymentController::class, 'receiptData'])->name('receipt.data');
                Route::post('/receipt/store', [PaymentController::class, 'receiptSave'])->name('receipt.store');
                Route::get('/receipt/edit-data/{id}', [PaymentController::class, 'receiptEditData'])->name('receipt.edit-data');
                Route::post('/receipt/update/{id}',   [PaymentController::class, 'receiptUpdate'])->name('receipt.update');
                Route::post('/receipt/delete/{id}',   [PaymentController::class, 'receiptDelete'])->name('receipt.delete');

                Route::get('/contra', [PaymentController::class, 'contraView'])->name('contra.index');
                Route::post('/contra/store', [PaymentController::class, 'contraSave'])->name('contra.store');
                Route::get('/contra/data', [PaymentController::class, 'contraData'])->name('contra.data');
                Route::get('/contra/edit-data/{id}', [PaymentController::class, 'contraEditData'])->name('contra.edit-data');
                Route::post('/contra/update/{id}',   [PaymentController::class, 'contraUpdate'])->name('contra.update');
                Route::post('/contra/delete/{id}',   [PaymentController::class, 'contraDelete'])->name('contra.delete');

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

                Route::get('direct-company-register', [PaymentController::class, 'directCompanyRegisterView'])->name('direct-company-register');
                Route::get('direct-company-register/data', [PaymentController::class, 'directCompanyRegisterData'])->name('direct-company-register.data');

                Route::get('/dynemice-reports/chart-data', [ReportController::class, 'chartReportData'])->name('dynemice-reports.chart-data');

                Route::get('/enquiry-source-report-chart', [EnquirysourceController::class, 'leadReportChart'])->name('enquiry-source.report-chart');

                // gate pass
                Route::get('/gate-pass', [GatepassController::class, 'index'])->name('gate-pass');
                Route::get('/gate-pass/data', [GatepassController::class, 'getData'])->name('gate-pass.data');
                Route::get('/gate-pass-entry', [GatepassController::class, 'add'])->name('gate-pass-entry');
                Route::post('/gate-pass/store', [GatepassController::class, 'store'])->name('gate-pass.store');
                Route::post('/gate-pass/upload-image', [GatepassController::class, 'uploadImage'])->name('gate-pass.upload-image');
                Route::get('/gate-pass/download-image',  [GatepassController::class, 'downloadImage'])->name('gate-pass.download-image');
                Route::get('/gate-pass/{id}', [GatepassController::class, 'show'])->name('gate-pass.show');
                Route::get('/gate-pass/edit/{id}',    [GatepassController::class, 'edit'])->name('gate-pass.edit');
                Route::post('/gate-pass/update/{id}', [GatepassController::class, 'update'])->name('gate-pass.update');

                // gate pass Out
                Route::get('/gate-pass-out', [GatepassController::class, 'gatePassOut'])->name('gate-pass-out');
                Route::get('/gate-pass-out/data', [GatepassController::class, 'getOutData'])->name('gate-pass-out.data');
                Route::get('/gate-pass-out/voices', [GatepassController::class, 'outVoices'])->name('gate-pass-out.voices');
                Route::get('/gate-pass-out-entry', [GatepassController::class, 'outAdd'])->name('gate-pass-out-entry');
                Route::post('/gate-pass-out/store', [GatepassController::class, 'outStore'])->name('gate-pass-out.store');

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
                Route::get('/job-card/{id}', [JobCardController::class, 'show'])->name('job-card.show');
                Route::get('/job-card/pdf/{id}', [JobCardController::class, 'jobCardPDF'])->name('job-card.pdf');
                Route::get('/get-job-card-details{id}', [JobCardController::class, 'getJobCardDetails'])->name('get-job-card-details');

                // spare part item
                Route::get('/spare-part-item', [SparepartitemController::class, 'index'])->name('spare-part-item');
                Route::get('/spare-part-item/data', [SparepartitemController::class, 'getData'])->name('spare-part-item.data');
                Route::post('/spare-part-item/store', [SparepartitemController::class, 'store'])->name('spare-part-item.store');
                Route::get('/spare-part-item/edit/{id}', [SparepartitemController::class, 'edit'])->name('spare-part-item.edit');
                Route::post('/spare-part-item/update/{id}', [SparepartitemController::class, 'update'])->name('spare-part-item.update');
                Route::delete('/spare-part-item/delete/{id}', [SparepartitemController::class, 'destroy'])->name('spare-part-item.delete');
                Route::get('/spare-part-item/list', [SparepartitemController::class, 'accessoriesItemList'])->name('spare-part-item.list');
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

                Route::get('/spare-part-purchase-edit/{id}', [SparepartpurchaseController::class, 'edit'])->name('spare-part-purchase.edit');
                Route::post('/spare-part-purchase-update', [SparepartpurchaseController::class, 'update'])->name('spare-part-purchase.update');

                Route::get('/spare-part-stock-report', [SparepartpurchaseController::class, 'sparePartStockReport'])->name('spare-part-stock-report');
                Route::get('/spare-part-stock-report/data', [SparepartpurchaseController::class, 'sparePartStockReportData'])->name('spare-part-stock-report.data');
                Route::get('/spare-part-stock-report-details/data', [SparepartpurchaseController::class, 'sparePartStockReportDetailsData'])->name('spare-part-stock-report-details.data');
                Route::get('/spare-part-stock-report-details/{id}', [SparepartpurchaseController::class, 'sparePartItemDetails'])->name('spare-part-stock-report-details');
                Route::get('/spare-part-stock-report/variants/{id}', [SparepartpurchaseController::class, 'sparePartItemVariants'])->name('spare-part-stock-report.variants');
                Route::get('/spare-part-purchase/sales-invoice-data',[SparepartpurchaseController::class, 'salesInvoiceData'])->name('spare-part-purchase.sales-invoice-data');

                // spare-part sales
                Route::get('/spare-part/sales-register', [SparepartsalesController::class, 'index'])->name('spare-part.sales-register');
                Route::get('/spare-part/sales-register/data', [SparepartsalesController::class, 'getData'])->name('spare-part.sales-register.data');
                Route::get('/spare-part/sales-entry', [SparepartsalesController::class, 'add'])->name('spare-part.sales-entry');
                Route::post('/spare-part/sales-entry/store', [SparepartsalesController::class, 'store'])->name('spare-part.sales-entry.store');
                Route::get('spare-part/sales-entry/view/{encryptedId}', [SparepartsalesController::class, 'view'])->name('spare-part.sales-entry.view');
                Route::get('/spare-part/sales-register/print/{encryptedId}', [SparepartsalesController::class, 'print'])->name('spare-part.sales-register.print');

            });

        });

    });

});
