<?php

use App\Http\Controllers\AccessoriesitemController;
use App\Http\Controllers\AjaxLocationController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ColourController;
use App\Http\Controllers\CompetitorModelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Employee\LoginController;
use App\Http\Controllers\Employee\PrintController;
use App\Http\Controllers\Employee\UsercompanyController;
use App\Http\Controllers\Employee\EmployeeLeaveController;
use App\Http\Controllers\Employee\EmployeeHelpDeskController;
use App\Http\Controllers\Employee\Hr\ExpenseCategoryController;
use App\Http\Controllers\Employee\EmployeeExpenseController;
use App\Http\Controllers\Employee\Hr\ExpenseRegisterController;

use App\Http\Controllers\Employee\SalesManager\DashboardController as SalesManagerDashboard;
use App\Http\Controllers\Employee\SalesManager\UseraccountController as SalesManagerUseraccountController;
use App\Http\Controllers\Employee\SalesManager\LeadController as SalesManagerLeadController;
use App\Http\Controllers\Employee\SalesManager\FollowupController as SalesManagerFollowupController;
use App\Http\Controllers\Employee\SalesManager\BookingController as SalesManagerBookingController;
use App\Http\Controllers\Employee\SalesManager\VehiclePurchaseController as SalesManagerPurchaseController;
use App\Http\Controllers\Employee\SalesManager\StockController as SalesManagerStockController;
use App\Http\Controllers\Employee\SalesManager\AccessoriespurchaseController as SalesManagerAccessoriespurchaseController;
use App\Http\Controllers\Employee\SalesManager\SparepartpurchaseController as SalesManagerSparepartpurchaseController;
use App\Http\Controllers\Employee\SalesManager\PaymentController as SalesManagerPaymentController;
use App\Http\Controllers\Employee\SalesManager\VehicleStockTransferController as SalesManagerVehicleStockTransferController;
use App\Http\Controllers\Employee\SalesManager\DirectsalesController as SalesManagerDirectsalesController;
use App\Http\Controllers\Employee\SalesManager\EventController as SalesManagerEventController;

use App\Http\Controllers\Employee\SalesExecutive\DashboardController as SalesExecutiveDashboard;
use App\Http\Controllers\Employee\SalesExecutive\UseraccountController as SalesExecutiveUseraccountController;
use App\Http\Controllers\Employee\SalesExecutive\LeadController as SalesExecutiveLeadController;
use App\Http\Controllers\Employee\SalesExecutive\FollowupController as SalesExecutiveFollowupController;
use App\Http\Controllers\Employee\SalesExecutive\BookingController as SalesExecutiveBookingController;
use App\Http\Controllers\Employee\SalesExecutive\VehiclePurchaseController as SalesExecutivePurchaseController;
use App\Http\Controllers\Employee\SalesExecutive\StockController as SalesExecutiveStockController;
use App\Http\Controllers\Employee\SalesExecutive\PaymentController as SalesExecutivePaymentController;
use App\Http\Controllers\Employee\SalesExecutive\DirectsalesController as SalesExecutiveDirectsalesController;
use App\Http\Controllers\Employee\SalesExecutive\VehicleStockTransferController as SalesExecutiveVehicleStockTransferController;
use App\Http\Controllers\Employee\SalesExecutive\EventController as SalesExecutiveEventController;

use App\Http\Controllers\Employee\VehicleIncharge\DashboardController as VehicleInchargeDashboard;
use App\Http\Controllers\Employee\VehicleIncharge\VehiclePurchaseController as VehicleInchargeVehiclePurchaseController;

use App\Http\Controllers\Employee\Accountant\DashboardController as AccountantDashboard;
use App\Http\Controllers\Employee\Accountant\SalesController as AccountantSalesController;
use App\Http\Controllers\Employee\Accountant\PaymentController as AccountantPaymentController;
use App\Http\Controllers\Employee\Accountant\LadgerController as AccountantLadgerController;
use App\Http\Controllers\Employee\Accountant\VehiclePurchaseController as AccountantVehiclePurchaseController;
use App\Http\Controllers\Employee\Accountant\UseraccountController as AccountantUseraccountController;
use App\Http\Controllers\Employee\Accountant\BookingController as AccountantBookingController;
use App\Http\Controllers\Employee\Accountant\AccessoriespurchaseController as AccountantAccessoriespurchaseController;
use App\Http\Controllers\Employee\Accountant\SparepartpurchaseController as AccountantSparepartpurchaseController;
use App\Http\Controllers\Employee\Accountant\DirectsalesController as AccountantDirectsalesController;
use App\Http\Controllers\Employee\Accountant\PurchaseRegisterController as AccountantPurchaseRegisterController;
use App\Http\Controllers\Employee\Accountant\SalesRegisterController as AccountantSalesRegisterController;


use App\Http\Controllers\Employee\RTO\DashboardController as RTODashboard;
use App\Http\Controllers\Employee\RTO\BookingController as RTOBookingController;
use App\Http\Controllers\Employee\RTO\VehiclePurchaseController as RTOVehiclePurchaseController;
use App\Http\Controllers\Employee\RTO\VehiclePurchaseOrderController as RTOVehiclePurchaseOrderController;
use App\Http\Controllers\Employee\RTO\AccessoriesPurchaseOrderController as RTOAccessoriesPurchaseOrderController;
use App\Http\Controllers\Employee\RTO\GrnApprovalController as RTOGrnApprovalController;
use App\Http\Controllers\Employee\RTO\AccessoriespurchaseController as RTOAccessoriespurchaseController;
use App\Http\Controllers\Employee\RTO\VehicleStockTransferController as RTOVehicleStockTransferController;
use App\Http\Controllers\Employee\RTO\DirectsalesController as RTODirectsalesController;

use App\Http\Controllers\Employee\WorkShopManager\DashboardController as WorkShopManagerDashboard;
use App\Http\Controllers\Employee\WorkShopManager\UseraccountController as WorkShopManagerUseraccountController;
use App\Http\Controllers\Employee\WorkShopManager\LabourCodeController as WorkShopManagerLabourCodeController;
use App\Http\Controllers\Employee\WorkShopManager\PartsCodeController as WorkShopManagerPartsCodeController;
use App\Http\Controllers\Employee\WorkShopManager\CustomerVoiceController as WorkShopManagerCustomerVoiceController;
use App\Http\Controllers\Employee\WorkShopManager\ComplaintController as WorkShopManagerComplaintController;
use App\Http\Controllers\Employee\WorkShopManager\SolutionController as WorkShopManagerSolutionController;
use App\Http\Controllers\Employee\WorkShopManager\GatepassController as WorkShopManagerGatepassController;
use App\Http\Controllers\Employee\WorkShopManager\AppointmentController as WorkShopManagerAppointmentController;
use App\Http\Controllers\Employee\WorkShopManager\JobCardController as WorkShopManagerJobCardController;
use App\Http\Controllers\Employee\WorkShopManager\SparepartitemController as WorkShopManagerSparepartitemController;
use App\Http\Controllers\Employee\WorkShopManager\SparepartPurchaseOrderController as WorkShopManagerSparepartPurchaseOrderController;
use App\Http\Controllers\Employee\WorkShopManager\SparepartpurchaseController as WorkShopManagerSparepartpurchaseController;
use App\Http\Controllers\Employee\WorkShopManager\SparepartsalesController as WorkShopManagerSparepartsalesController;

use App\Http\Controllers\Employee\ServiceManager\DashboardController as ServiceManagerDashboard;
use App\Http\Controllers\Employee\ServiceManager\UseraccountController as ServiceManagerUseraccountController;
use App\Http\Controllers\Employee\ServiceManager\LabourCodeController as ServiceManagerLabourCodeController;
use App\Http\Controllers\Employee\ServiceManager\PartsCodeController as ServiceManagerPartsCodeController;
use App\Http\Controllers\Employee\ServiceManager\CustomerVoiceController as ServiceManagerCustomerVoiceController;
use App\Http\Controllers\Employee\ServiceManager\ComplaintController as ServiceManagerComplaintController;
use App\Http\Controllers\Employee\ServiceManager\SolutionController as ServiceManagerSolutionController;
use App\Http\Controllers\Employee\ServiceManager\GatepassController as ServiceManagerGatepassController;
use App\Http\Controllers\Employee\ServiceManager\AppointmentController as ServiceManagerAppointmentController;
use App\Http\Controllers\Employee\ServiceManager\JobCardController as ServiceManagerJobCardController;
use App\Http\Controllers\Employee\ServiceManager\SparepartitemController as ServiceManagerSparepartitemController;
use App\Http\Controllers\Employee\ServiceManager\SparepartPurchaseOrderController as ServiceManagerSparepartPurchaseOrderController;
use App\Http\Controllers\Employee\ServiceManager\SparepartpurchaseController as ServiceManagerSparepartpurchaseController;
use App\Http\Controllers\Employee\ServiceManager\SparepartsalesController as ServiceManagerSparepartsalesController;


use App\Http\Controllers\Employee\Advisor\DashboardController as AdvisorDashboard;
use App\Http\Controllers\Employee\Advisor\GatepassController as AdvisorGatepassController;
use App\Http\Controllers\Employee\Mechanical\DashboardController as MechanicalDashboard;
use App\Http\Controllers\Employee\Mechanical\GatepassController as MechanicalGatepassController;

use App\Http\Controllers\Employee\StoreManager\DashboardController as StoreManagerDashboard;
use App\Http\Controllers\Employee\StoreManager\JobCardPartRequestController as StoreManagerJobCardPartRequestController;
use App\Http\Controllers\Employee\StoreManager\PartRequestController as StoreManagerPartRequestController;

use App\Http\Controllers\Employee\Hr\EmployeeMonthlyOverviewController;
use App\Http\Controllers\Employee\Hr\AttendanceController;
use App\Http\Controllers\Employee\Hr\EmployeeRegisterController;
use App\Http\Controllers\Employee\Hr\EmployeeInterviewController;
use App\Http\Controllers\Employee\Hr\DashboardController as HrDashboard;
use App\Http\Controllers\Employee\Hr\LeaveApprovalController;
use App\Http\Controllers\Employee\Hr\HelpDeskController;
use App\Http\Controllers\Employee\Hr\PolicyController;
use App\Http\Controllers\Employee\Hr\LeaveBalanceReportController;
use App\Http\Controllers\Employee\Hr\LeaveTypeController;
use App\Http\Controllers\Employee\Hr\PayrollController;
use App\Http\Controllers\Employee\Hr\AttendanceSettingController;
use App\Http\Controllers\Employee\Hr\AnnouncementController;
use App\Http\Controllers\Employee\Hr\OvertimePenaltyReportController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\FinanceSchemeController;
use App\Http\Controllers\JobCardController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SchemeController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\VehicleitemController;
use App\Http\Controllers\VehiclePurchaseOrderController;

/*
|--------------------------------------------------------------------------
| Employee Login (NO middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('employee')->group(function () {

    Route::get('/', [LoginController::class, 'showSigninForm'])
        ->name('employee.login');

    Route::get('/login', [LoginController::class, 'showSigninForm']);

    Route::post('/login', [LoginController::class, 'signin'])
        ->name('employee.login.submit');

    Route::get('/logout', [LoginController::class, 'logout'])
        ->name('employee.logout');
});

/*
|--------------------------------------------------------------------------
| Employee Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'employee.auth',
])->group(function () {

    // select company
    Route::get('/employee/select-company', [UsercompanyController::class, 'selectCompany'])->name('employee.select-company');
    Route::post('/employee/select-year', [UsercompanyController::class, 'selectYear'])->name('employee.select-year');

    Route::middleware([\App\Http\Middleware\EnsureCompanySelected::class])->group(function () {

        Route::view('/employee-comming-soon', 'pages.employee_comming_soon')->name('employee.comming-soon');

        Route::prefix('employee/mobile-tracking')->middleware('throttle:60,1')
            ->controller(\App\Http\Controllers\Employee\MobileTrackingController::class)->group(function () {
                Route::get('status', 'status');
                Route::post('record', 'record');
                Route::post('reminders', 'pendingReminder');
                Route::middleware('employee.role:hr')->group(function () {
                    Route::get('employees', 'employees');
                    Route::post('remind/{id}', 'remind')->whereNumber('id');
                    Route::get('history/{id}', 'history')->whereNumber('id');
                });
            });

        Route::prefix('employee/announcements')->name('employee.announcements.')->group(function () {
            Route::view('/', 'employee.announcements')->name('index');
            Route::get('/data', [AnnouncementController::class, 'data'])->name('data');
            Route::get('/media/{id}', [AnnouncementController::class, 'media'])->whereNumber('id')->name('media');
        });

        Route::prefix('employee/policies')->name('employee.policies.')
            ->controller(\App\Http\Controllers\Employee\EmployeePolicyController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}/view', 'preview')->whereNumber('id')->name('view');
                Route::get('/{id}/download', 'download')->whereNumber('id')->name('download');
            });

        //Employee Coming Soon
        Route::view('/employee-announcement-comming-soon', 'employee.comming_soon')->name('employee.announcement-comming-soon');

        Route::get('/api/employee/group', [AjaxLocationController::class, 'group'])->name('api.employee.group');

        Route::get('/employee/model/list', [ModelController::class, 'employeeModelsList'])->name('employee.model.list');
        Route::get('/employee/variant/list', [VariantController::class, 'employeeVariantList'])->name('employee.variant.list');
        Route::get('/employee/colour/list', [ColourController::class, 'employeeColourList'])->name('employee.colour.list');
        Route::get('/employee/get-finance-scheme/{id}', [FinanceSchemeController::class, 'getFinanceSchemeData'])->name('employee.get-finance-scheme');
        Route::get('/employee/finance-scheme/list', [FinanceSchemeController::class, 'employeeFinanceSchemeList'])->name('employee.finance-scheme.list');
        Route::get('/employee/variant-details', [VariantController::class, 'employeeGetVariantDetails'])->name('employee.variant.details');
        Route::get('/employee/variant/accessories', [VariantController::class, 'employeeGetVariantAccessories'])->name('employee.variant.accessories');
        Route::get('/employee/create-finance/list', [FinanceController::class, 'employeeFinanceList'])->name('employee.create-finance.list');
        Route::get('/employee/scheme/list', [SchemeController::class, 'employeeList'])->name('employee.scheme.list');
        Route::get('/employee/voucher/preview/{id}', [PaymentController::class, 'employeePreview'])->name('employee.voucher.preview');
        Route::get('/employee/booking/payment-history', [SalesManagerBookingController::class, 'getPaymentHistory'])->name('employee.booking.payment-history');

        Route::get('/employee/download-quotation/{encId}/{type}', [SalesManagerLeadController::class, 'downloadPdf'])->name('employee.download.quotation');
        Route::get('/employee/delivery-print/{id}', [PrintController::class, 'deliveryPrint'])->name('employee.delivery.print');
        Route::get('/employee/invoice-print/{id}', [PrintController::class, 'invoicePrint'])->name('employee.invoice.print');
        Route::get('/employee/gate-pass-print/{id}', [PrintController::class, 'gatePassPrint'])->name('employee.gate-pass.print');
        Route::get('/employee/direct-sales/print/{encId}', [PrintController::class, 'directSalesPrint'])->name('employee.direct-sales.print');
        Route::get('/employee/vehicle-stock-transfer/print/{id}', [PrintController::class, 'stockTransferPrint'])->name('employee.vehicle-stock-transfer.print');

        Route::get('/employee/get-lead-details/{id}', [SalesManagerLeadController::class, 'getLeadDetails'])->name('employee.get-lead-details');
        Route::get('/employee/get-job-card-details/{id}', [JobCardController::class, 'getJobCardDetails'])->name('get-job-card-details');
        Route::get('/employee/create-account/group-account-list/{id}', [SalesManagerUseraccountController::class, 'getGroupAccountList'])->name('employee.create-account.group-account-list');
        Route::get('/employee/create-account/supplier-list', [SalesManagerUseraccountController::class, 'getSupplierAccountList'])->name('employee.create-account.supplier-list');
        Route::get('/employee/create-account/customer-list', [SalesManagerUseraccountController::class, 'getCustomerAccountList'])->name('employee.create-account.customer-list');
        Route::get('/employee/user-create-account/chcckState/{id}', [SalesManagerUseraccountController::class, 'chcckState'])->name('employee.user-create-account.chcckState');

        Route::get('/employee/create-branch/chcckState/{id}', [BranchController::class, 'employeeChcckState'])->name('employee.create-branch.chcckState');

        Route::get('/employee/create-item/get-items', [VehicleitemController::class, 'employeeGetItems'])->name('employee.vehicle-item-get');
        Route::get('/employee/accessories-item/get-items', [AccessoriesitemController::class, 'employeeGetItems'])->name('employee.accessories-item-get');
        Route::get('/employee/spare-part-item/get-items', [WorkShopManagerSparepartitemController::class, 'getItems'])->name('employee.spare-part-item-get');
        Route::get('/employee/accessories-purchase-order/get-data', [RTOAccessoriesPurchaseOrderController::class, 'orderData'])->name('employee.accessories-purchase-order.get-data');
        Route::get('/employee/spare-part-purchase-order/get-data', [WorkShopManagerSparepartPurchaseOrderController::class, 'orderData'])->name('employee.spare-part-purchase-order.get-data');

        // competitor-model
        Route::get('/employee/competitor-model/list', [CompetitorModelController::class, 'employeeList'])->name('employee.competitor-model.list');
        Route::post('/employee/competitor-model/store', [CompetitorModelController::class, 'employeeStore'])->name('employee.competitor-model.store');

        // employee attendance (all roles)
        Route::get('/employee/attendance', [\App\Http\Controllers\Employee\EmployeeAttendanceController::class, 'index'])
            ->name('employee.attendance.index');
        Route::get('/employee/attendance/data', [\App\Http\Controllers\Employee\EmployeeAttendanceController::class, 'data'])
            ->name('employee.attendance.data');
        Route::post('/employee/attendance/store', [\App\Http\Controllers\Employee\EmployeeAttendanceController::class, 'store'])
            ->name('employee.attendance.store');
        // Route::get('/employee/attendance/address', [\App\Http\Controllers\Employee\EmployeeAttendanceController::class, 'address'])
        //     ->name('employee.attendance.address');

        Route::controller(EmployeeLeaveController::class)->prefix('employee/leave')->name('employee.leave.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('data', 'data')->name('data');
            Route::get('preview', 'preview')->name('preview');
            Route::post('/', 'store')->name('store');
            Route::post('{id}/cancel', 'cancel')->whereNumber('id')->name('cancel');
            Route::get('{id}/attachment', 'attachment')->whereNumber('id')->name('attachment');
        });

        Route::controller(EmployeeHelpDeskController::class)
            ->prefix('employee/help-desk')
            ->name('employee.helpdesk.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('data', 'data')->name('data');

                // Generate next ticket number
                Route::get('next-ticket-no', 'nextTicketNo')->name('next-ticket-no');

                Route::post('/', 'store')->name('store');
                Route::get('pending-count', 'pendingCount')->name('pending-count');
            });

        // Employee Expense Claim
        Route::controller(EmployeeExpenseController::class)
            ->prefix('employee/expense')
            ->name('employee.expense.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('data', 'data')->name('data');
                Route::post('/', 'store')->name('store');

                Route::get('{id}/proof', 'proof')->whereNumber('id')->name('proof');
            });

        Route::middleware('employee.role:sales_manager')
            ->prefix('employee/sales-manager')
            ->name('employee.salesmanager.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [SalesManagerDashboard::class, 'index'])->name('dashboard');
                Route::get('/dashboard/model-chart-data', [SalesManagerDashboard::class, 'modelChartReportData'])->name('dashboard.model-chart-data');
                Route::get('/enquiry-source-report-chart', [SalesManagerDashboard::class, 'enquirySourceReportChart'])->name('enquiry-source.report-chart');
                Route::get('/dashboard/branch-lead-count', [SalesManagerDashboard::class, 'branchWiseLeadCount'])->name('dashboard.branch-lead-count');

                Route::get('/branch-wise-inventory', [SalesManagerStockController::class, 'branchWiseInventory'])->name('branch-wise-inventory');
                Route::get('/stock/branch-wise-inventory-data', [SalesManagerStockController::class, 'branchWiseInventoryData'])->name('stock.branchWiseInventoryData');
                Route::get('stock/branch-wise-inventory/detail', [SalesManagerStockController::class, 'branchWiseInventoryDetail'])->name('stock.branchWiseInventoryDetail');

                // create account
                Route::get('/create-account', [SalesManagerUseraccountController::class, 'index'])->name('create-account.index');
                Route::get('/create-account/data', [SalesManagerUseraccountController::class, 'getData'])->name('create-account.data');
                Route::post('/user-create-account/store', [SalesManagerUseraccountController::class, 'store'])->name('user-create-account.store');
                Route::get('/user-create-account/edit/{id}', [SalesManagerUseraccountController::class, 'edit'])->name('user-create-account.edit');
                Route::post('/user-create-account/update/{id}', [SalesManagerUseraccountController::class, 'update'])->name('user-create-account.update');
                Route::get('/user-create-account', [SalesManagerUseraccountController::class, 'add'])->name('user-create-account.add');
                Route::get('/user-create-account/group/{id}', [SalesManagerUseraccountController::class, 'createAccount'])->name('user-create-account.group');
                Route::get('/user-create-account/chcckState/{id}', [SalesManagerUseraccountController::class, 'chcckState'])->name('user-create-account.chcckState');
                Route::get('/create-account/group-account-list/{id}', [SalesManagerUseraccountController::class, 'getGroupAccountList'])->name('create-account.group-account-list');
                Route::get('/create-account/customer-list', [SalesManagerUseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
                Route::get('/create-account/supplier-list', [SalesManagerUseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');

                // Create Lead
                Route::get('/create-lead', [SalesManagerLeadController::class, 'index'])->name('create-lead');
                Route::post('/create-lead/store', [SalesManagerLeadController::class, 'store'])->name('create-lead.store');
                Route::get('/create-lead/data', [SalesManagerLeadController::class, 'getData'])->name('create-lead.data');
                Route::get('/create-lead/edit/{id}', [SalesManagerLeadController::class, 'edit'])->name('create-lead.edit');
                Route::post('/edit-lead/update', [SalesManagerLeadController::class, 'update'])->name('edit-lead.update');
                Route::get('/get-lead-details/{id}', [SalesManagerLeadController::class, 'getLeadDetails'])->name('get-lead-details');
                Route::get('/get-lead-data/{id}', [SalesManagerLeadController::class, 'getLeadData'])->name('get-lead-data');
                Route::get('/get-quotation-data/{id}', [SalesManagerLeadController::class, 'getQuotationData'])->name('get-quotation-data');
                Route::get('/send-brochure/{encId}', [SalesManagerLeadController::class, 'sendBrochure'])->name('send.brochure');

                Route::get('/quotation', [SalesManagerLeadController::class, 'quotation'])->name('quotation');
                Route::get('/create-quotation', [SalesManagerLeadController::class, 'addQuotation'])->name('create-quotation');
                Route::get('/quotation/data', [SalesManagerLeadController::class, 'quotationData'])->name('quotation.data');
                Route::post('/quotation/store', [SalesManagerLeadController::class, 'quotationStore'])->name('quotation.store');
                Route::get('/old-quote', [SalesManagerLeadController::class, 'oldQuoteView'])->name('old-quote.index');
                Route::get('/old-quote/data', [SalesManagerLeadController::class, 'oldQuoteData'])->name('old-quote.data');
                Route::get('/old-quote-history/{id}', [SalesManagerLeadController::class, 'oldQuoteHistoryView'])->name('old-quote-history.index');
                Route::post('/cancel-lead/{encrypted_id}', [SalesManagerLeadController::class, 'cancelLead'])->name('lead.cancel');

                // test drive
                Route::get('/test-drive', [SalesManagerLeadController::class, 'testDriveView'])->name('test-drive');
                Route::post('/test-drive/store', [SalesManagerLeadController::class, 'TestDriveSave'])->name('test-drive.store');
                Route::get('/test-drive/chart-data', [SalesManagerLeadController::class, 'testDriveChartReportData'])->name('test-drive.chart-data');
                Route::get('/test-drive/data', [SalesManagerLeadController::class, 'testDriveReportData'])->name('test-drive.data');
                Route::get('/test-drive-details/data', [SalesManagerLeadController::class, 'testDriveDetailsData'])->name('test-drive-details.data');
                Route::get('/test-drive-details/{id}', [SalesManagerLeadController::class, 'testDriveDetails'])->name('test-drive-details.index');

                // follow-up
                Route::get('/followup/{id}', [SalesManagerFollowupController::class, 'index'])->name('followup.index');
                Route::post('/followup-history/store', [SalesManagerFollowupController::class, 'followupHistorystore'])->name('followup-history.store');
                Route::post('/followup-history/add-feedback', [SalesManagerFollowupController::class, 'followupHistoryAddFeedback'])->name('followup-history.addFeedback');
                Route::get('/followup-history/{id}', [SalesManagerFollowupController::class, 'followupHistoryView'])->name('followup-history.index');
                Route::get('/today-followup', [SalesManagerFollowupController::class, 'todayFollowupView'])->name('today-followup.index');
                Route::get('/today-followup/data', [SalesManagerFollowupController::class, 'todayFollowupData'])->name('today-followup.data');

                // Booking
                Route::get('/booking', [SalesManagerBookingController::class, 'index'])->name('booking');
                Route::get('/booking/data', [SalesManagerBookingController::class, 'getData'])->name('booking.data');
                Route::get('/create-booking', [SalesManagerBookingController::class, 'addBooking'])->name('create-booking');
                Route::post('/booking/store', [SalesManagerBookingController::class, 'store'])->name('booking.store');
                Route::get('/booking/edit/{id}', [SalesManagerBookingController::class, 'edit'])->name('booking.edit');
                Route::post('/booking/update', [SalesManagerBookingController::class, 'update'])->name('booking.update');
                Route::get('/get-booking-data/{id}', [SalesManagerBookingController::class, 'getBookingData'])->name('get-booking-data');
                Route::get('/get-booking-details/{id}', [SalesManagerBookingController::class, 'getBookingDetails'])->name('get-booking-details');
                Route::post('/booking/save-payment', [SalesManagerBookingController::class, 'savePayment'])->name('booking.save-payment');
                Route::get('/booking/payment-history', [SalesManagerBookingController::class, 'getPaymentHistory'])->name('booking.payment-history');
                Route::post('/booking/cancel/{id}', [SalesManagerBookingController::class, 'bookingCancel'])->name('booking.cancel');
                Route::get('/booking/payment/{id}', [SalesManagerBookingController::class, 'getPayment'])->name('booking.payment.get');
                Route::post('/booking/payment/update', [SalesManagerBookingController::class, 'updatePayment'])->name('booking.payment.update');
                Route::post('/booking/save-finance-payment', [SalesManagerBookingController::class, 'saveFinancePayment'])->name('booking.save-finance-payment');
                Route::post('/booking/payment-delete', [SalesManagerBookingController::class, 'deletePayment'])->name('booking.payment.delete');

                Route::get('/new-chassis-allot/{encryptedId}', [SalesManagerBookingController::class, 'newChassisAllot'])->name('new-chassis-allot');
                Route::post('/new-chassis-allot/store', [SalesManagerBookingController::class, 'newChassisAllotStore'])->name('new-chassis-allot.store');

                // booking refund
                Route::get('/booking-refund', [SalesManagerLeadController::class, 'bookingRefund'])->name('booking-refund');
                Route::get('/booking-refund/data', [SalesManagerLeadController::class, 'bookingRefundData'])->name('booking-refund.data');
                Route::post('/booking-refund/store', [SalesManagerPaymentController::class, 'bookingRefundSave'])->name('booking-refund.store');
                Route::get('/booking-balance/payment-history/{id}', [SalesManagerPaymentController::class, 'bookingBalacePaymentHistory'])->name('booking-balance.payment-history');

                Route::get('/chassis-allocation', [SalesManagerBookingController::class, 'chassisAllocation'])->name('chassis-allocation');
                Route::post('/chassis-allocation/data', [SalesManagerBookingController::class, 'chassisAllocationGetData'])->name('chassis-allocation.data');
                Route::get('/chassis-allocation/select', [SalesManagerBookingController::class, 'chassisAllocationSelect'])->name('chassis-allocation.select');
                Route::post('/chassis-allocation/store', [SalesManagerBookingController::class, 'chassisAllocationStore'])->name('chassis-allocation.store');
                Route::get('/vehicle-delivery/view/{id}', [SalesManagerBookingController::class, 'vehicleDeliveryView'])->name('vehicle-delivery.view');

                Route::get('/chassis-approved-request', [SalesManagerBookingController::class, 'chassisApprovedRequest'])->name('chassis-approved-request');
                Route::get('/chassis-approved-request/data', [SalesManagerBookingController::class, 'chassisApprovedRequestData'])->name('chassis-approved-request.data');
                Route::get('/chassis-approved-request/details/{id}', [SalesManagerBookingController::class, 'chassisApprovedRequestDetails'])->name('chassis-approved-request.details');
                Route::post('/chassis-approved-request/update-status', [SalesManagerBookingController::class, 'updateRequestStatus'])->name('chassis-approved-request.update-status');

                // purchase
                Route::get('/grn-report', [SalesManagerPurchaseController::class, 'index'])->name('grn-report');
                Route::get('/grn-report/data', [SalesManagerPurchaseController::class, 'getData'])->name('grn-report.data');
                Route::post('/purchase/transport/update', [SalesManagerPurchaseController::class, 'updateTransportDetails'])->name('purchase.transport.update');
                Route::get('/vehicle-purchase-item/{id}', [SalesManagerPurchaseController::class, 'purchaseItemView'])->name('vehicle-purchase-item.view');
                Route::post('/vehicle-purchase-item/update/{id}', [SalesManagerPurchaseController::class, 'purchaseDetailsUpdate'])->name('vehicle-purchase-item.update');
                Route::get('vehicle-purchase-item/view/{id}', [SalesManagerPurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');

                // stock
                Route::get('/vehicle-stock-register', [SalesManagerStockController::class, 'index'])->name('vehicle-stock-register');
                Route::get('/vehicle-stock-register/data', [SalesManagerStockController::class, 'getData'])->name('vehicle-stock-register.data');

                Route::get('/accessories-stock-report', [SalesManagerAccessoriespurchaseController::class, 'accessoriesStockReport'])->name('accessories-stock-report');
                Route::get('/accessories-stock-report/data', [SalesManagerAccessoriespurchaseController::class, 'accessoriesStockReportData'])->name('accessories-stock-report.data');
                Route::get('/accessories-stock-report-details/data', [SalesManagerAccessoriespurchaseController::class, 'accessoriesStockReportDetailsData'])->name('accessories-stock-report-details.data');
                Route::get('/accessories-stock-report-details/{id}', [SalesManagerAccessoriespurchaseController::class, 'accessoriesStockReportDetails'])->name('accessories-stock-report-details');
                Route::get('/accessories-stock-details/modal', [SalesManagerAccessoriespurchaseController::class, 'accessoriesStockModalData'])->name('accessories-stock-details.modal');

                Route::get('/spare-part-stock-report', [SalesManagerSparepartpurchaseController::class, 'sparePartStockReport'])->name('spare-part-stock-report');
                Route::get('/spare-part-stock-report/data', [SalesManagerSparepartpurchaseController::class, 'sparePartStockReportData'])->name('spare-part-stock-report.data');
                Route::get('/spare-part-stock-report-details/data', [SalesManagerSparepartpurchaseController::class, 'sparePartStockReportDetailsData'])->name('spare-part-stock-report-details.data');
                Route::get('/spare-part-stock-report-details/{id}', [SalesManagerSparepartpurchaseController::class, 'sparePartItemDetails'])->name('spare-part-stock-report-details');
                Route::get('/spare-part-stock-details/modal', [SalesManagerSparepartpurchaseController::class, 'sparePartStockModalData'])->name('spare-part-stock-details.modal');

                // stock transfer
                Route::get('/vehicle-stock-transfer', [SalesManagerVehicleStockTransferController::class, 'index'])->name('vehicle-stock-transfer');
                Route::get('/vehicle-stock-transfer/data', [SalesManagerVehicleStockTransferController::class, 'getData'])->name('vehicle-stock-transfer.data');
                Route::get('/vehicle-stock-transfer-entry', [SalesManagerVehicleStockTransferController::class, 'add'])->name('vehicle-stock-transfer-entry');
                Route::post('/vehicle-stock-transfer/store', [SalesManagerVehicleStockTransferController::class, 'store'])->name('vehicle-stock-transfer.store');
                Route::get('/vehicle-stock-transfer/items/{id}', [SalesManagerVehicleStockTransferController::class, 'getItems'])->name('vehicle-stock-transfer.items');
                Route::get('/vehicle-stock-transfer/view/{id}', [SalesManagerVehicleStockTransferController::class, 'show'])->name('vehicle-stock-transfer.show');
                Route::post('/vehicle-stock-transfer/verify-item/{encId}', [SalesManagerVehicleStockTransferController::class, 'verifyItem'])->name('vehicle-stock-transfer.verify-item');
                Route::get('vehicle-stock-transfer/sub-dealer-variant-data/{purchasedetailsId}', [SalesManagerVehicleStockTransferController::class, 'getSubDealerVariantData'])->name('vehicle-stock-transfer.sub_dealer_variant_data');
                Route::get('/vehicle-stock-transfer/sub-dealer-price-dates/{purchasedetailsId}', [SalesManagerVehicleStockTransferController::class, 'getSubDealerPriceDates'])->name('vehicle-stock-transfer.sub-dealer-price-dates');
                Route::post('/purchase/check-duplicate-chassis-battery', [AccountantVehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('/vehicle-stock-transfer/edit/{id}', [SalesManagerVehicleStockTransferController::class, 'edit'])->name('vehicle-stock-transfer.edit');
                Route::post('/vehicle-stock-transfer/update/{id}', [SalesManagerVehicleStockTransferController::class, 'update'])->name('vehicle-stock-transfer.update');
                Route::post('/vehicle-stock-approval/reject-item/{encId}', [SalesManagerVehicleStockTransferController::class, 'rejectItem'])->name('vehicle-stock-approval.reject-item');

                Route::get('/stock-reject-report', [SalesManagerVehicleStockTransferController::class, 'rejectReport'])->name('stock-reject-report');
                Route::get('/stock-reject-report/data', [SalesManagerVehicleStockTransferController::class, 'rejectReportData'])->name('stock-reject-report.data');

                Route::get('/vehicle-stock-approval', [SalesManagerVehicleStockTransferController::class, 'approvalIndex'])->name('vehicle-stock-approval');
                Route::get('/vehicle-stock-approval/data', [SalesManagerVehicleStockTransferController::class, 'approvalGetData'])->name('vehicle-stock-approval.data');
                Route::get('/vehicle-stock-approval/view/{id}', [SalesManagerVehicleStockTransferController::class, 'approvalShow'])->name('vehicle-stock-approval.show');

                Route::get('/b2b-report', [SalesManagerVehicleStockTransferController::class, 'b2bReport'])->name('b2b-report');
                Route::get('/b2b-report/data', [SalesManagerVehicleStockTransferController::class, 'b2bReportGetData'])->name('b2b-report.data');
                Route::get('/b2b-report/details/data', [SalesManagerVehicleStockTransferController::class, 'b2bReportDetailsData'])->name('b2b-report-details.data');
                Route::get('/b2b-report/details/{id}', [SalesManagerVehicleStockTransferController::class, 'b2bReportDetails'])->name('b2b-report.details');

                Route::get('payment-rejected', [SalesManagerPaymentController::class, 'paymentRejectedView'])->name('payment-rejected');
                Route::get('payment-rejected/data', [SalesManagerPaymentController::class, 'paymentRejectedData'])->name('payment-rejected.data');

                Route::get('/direct-sales', [SalesManagerDirectsalesController::class, 'index'])->name('direct-sales');
                Route::get('/direct-sales/data', [SalesManagerDirectsalesController::class, 'getData'])->name('direct-sales.data');
                Route::get('/direct-sales-entry', [SalesManagerDirectsalesController::class, 'add'])->name('direct-sales-entry');
                Route::post('/direct-sales/store', [SalesManagerDirectsalesController::class, 'store'])->name('direct-sales.store');

                // event
                Route::get('/active-event', [SalesManagerEventController::class, 'index'])->name('active-event');
                Route::get('/active-event/data', [SalesManagerEventController::class, 'getData'])->name('active-event.data');
                Route::post('/event/photo/store', [SalesManagerEventController::class, 'photoStore'])->name('event.photo.store');
                Route::post('/event/video/store', [SalesManagerEventController::class, 'videoStore'])->name('event.video.store');
                Route::post('/event/expanse/store', [SalesManagerEventController::class, 'expanseStore'])->name('event.expanse.store');
            });

        Route::middleware('employee.role:sales_executive')
            ->prefix('employee/sales-executive')
            ->name('employee.salesexecutive.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [SalesExecutiveDashboard::class, 'index'])->name('dashboard');

                // create account
                Route::get('/create-account', [SalesExecutiveUseraccountController::class, 'index'])->name('create-account.index');
                Route::get('/create-account/data', [SalesExecutiveUseraccountController::class, 'getData'])->name('create-account.data');
                Route::post('/user-create-account/store', [SalesExecutiveUseraccountController::class, 'store'])->name('user-create-account.store');
                Route::get('/user-create-account/edit/{id}', [SalesExecutiveUseraccountController::class, 'edit'])->name('user-create-account.edit');
                Route::post('/user-create-account/update/{id}', [SalesExecutiveUseraccountController::class, 'update'])->name('user-create-account.update');
                Route::get('/user-create-account', [SalesExecutiveUseraccountController::class, 'add'])->name('user-create-account.add');
                Route::get('/user-create-account/group/{id}', [SalesExecutiveUseraccountController::class, 'createAccount'])->name('user-create-account.group');
                Route::get('/user-create-account/chcckState/{id}', [SalesExecutiveUseraccountController::class, 'chcckState'])->name('user-create-account.chcckState');
                Route::get('/create-account/group-account-list/{id}', [SalesExecutiveUseraccountController::class, 'getGroupAccountList'])->name('create-account.group-account-list');
                Route::get('/create-account/customer-list', [SalesExecutiveUseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
                Route::get('/create-account/supplier-list', [SalesExecutiveUseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');
                Route::get('create-account/cash-account-list/{type}', [SalesExecutiveUseraccountController::class, 'getCashAccountList']);
                Route::get('create-account/bank-account-list/{type}', [SalesExecutiveUseraccountController::class, 'getBankAccountList']);

                // Create Lead
                Route::get('/create-lead', [SalesExecutiveLeadController::class, 'index'])->name('create-lead');
                Route::post('/create-lead/store', [SalesExecutiveLeadController::class, 'store'])->name('create-lead.store');
                Route::get('/create-lead/data', [SalesExecutiveLeadController::class, 'getData'])->name('create-lead.data');
                Route::get('/create-lead/edit/{id}', [SalesExecutiveLeadController::class, 'edit'])->name('create-lead.edit');
                Route::post('/edit-lead/update', [SalesExecutiveLeadController::class, 'update'])->name('edit-lead.update');
                Route::get('/get-lead-details/{id}', [SalesExecutiveLeadController::class, 'getLeadDetails'])->name('get-lead-details');
                Route::get('/get-lead-data/{id}', [SalesExecutiveLeadController::class, 'getLeadData'])->name('get-lead-data');
                Route::get('/get-quotation-data/{id}', [SalesExecutiveLeadController::class, 'getQuotationData'])->name('get-quotation-data');
                Route::get('/send-brochure/{encId}', [SalesExecutiveLeadController::class, 'sendBrochure'])->name('send.brochure');

                Route::get('/quotation', [SalesExecutiveLeadController::class, 'quotation'])->name('quotation');
                Route::get('/create-quotation', [SalesExecutiveLeadController::class, 'addQuotation'])->name('create-quotation');
                Route::get('/quotation/data', [SalesExecutiveLeadController::class, 'quotationData'])->name('quotation.data');
                Route::post('/quotation/store', [SalesExecutiveLeadController::class, 'quotationStore'])->name('quotation.store');
                Route::get('/old-quote', [SalesExecutiveLeadController::class, 'oldQuoteView'])->name('old-quote.index');
                Route::get('/old-quote/data', [SalesExecutiveLeadController::class, 'oldQuoteData'])->name('old-quote.data');
                Route::get('/old-quote-history/{id}', [SalesExecutiveLeadController::class, 'oldQuoteHistoryView'])->name('old-quote-history.index');
                Route::post('/cancel-lead/{encrypted_id}', [SalesExecutiveLeadController::class, 'cancelLead'])->name('lead.cancel');

                // test drive
                Route::get('/test-drive', [SalesExecutiveLeadController::class, 'testDriveView'])->name('test-drive');
                Route::post('/test-drive/store', [SalesExecutiveLeadController::class, 'TestDriveSave'])->name('test-drive.store');
                Route::get('/test-drive/chart-data', [SalesExecutiveLeadController::class, 'testDriveChartReportData'])->name('test-drive.chart-data');
                Route::get('/test-drive/data', [SalesExecutiveLeadController::class, 'testDriveReportData'])->name('test-drive.data');
                Route::get('/test-drive-details/data', [SalesExecutiveLeadController::class, 'testDriveDetailsData'])->name('test-drive-details.data');
                Route::get('/test-drive-details/{id}', [SalesExecutiveLeadController::class, 'testDriveDetails'])->name('test-drive-details.index');

                // follow-up
                Route::get('/followup/{id}', [SalesExecutiveFollowupController::class, 'index'])->name('followup.index');
                Route::post('/followup-history/store', [SalesExecutiveFollowupController::class, 'followupHistorystore'])->name('followup-history.store');
                Route::post('/followup-history/add-feedback', [SalesExecutiveFollowupController::class, 'followupHistoryAddFeedback'])->name('followup-history.addFeedback');
                Route::get('/followup-history/{id}', [SalesExecutiveFollowupController::class, 'followupHistoryView'])->name('followup-history.index');
                Route::get('/today-followup', [SalesExecutiveFollowupController::class, 'todayFollowupView'])->name('today-followup.index');
                Route::get('/today-followup/data', [SalesExecutiveFollowupController::class, 'todayFollowupData'])->name('today-followup.data');

                // Booking
                Route::get('/booking', [SalesExecutiveBookingController::class, 'index'])->name('booking');
                Route::get('/booking/data', [SalesExecutiveBookingController::class, 'getData'])->name('booking.data');
                Route::get('/create-booking', [SalesExecutiveBookingController::class, 'addBooking'])->name('create-booking');
                Route::post('/booking/store', [SalesExecutiveBookingController::class, 'store'])->name('booking.store');
                Route::get('/booking/edit/{id}', [SalesExecutiveBookingController::class, 'edit'])->name('booking.edit');
                Route::post('/booking/update', [SalesExecutiveBookingController::class, 'update'])->name('booking.update');
                Route::get('/get-booking-data/{id}', [SalesExecutiveBookingController::class, 'getBookingData'])->name('get-booking-data');
                Route::get('/get-booking-details/{id}', [SalesExecutiveBookingController::class, 'getBookingDetails'])->name('get-booking-details');
                Route::post('/booking/save-payment', [SalesExecutiveBookingController::class, 'savePayment'])->name('booking.save-payment');
                Route::get('/booking/payment-history', [SalesExecutiveBookingController::class, 'getPaymentHistory'])->name('booking.payment-history');
                Route::post('/booking/cancel/{id}', [SalesExecutiveBookingController::class, 'bookingCancel'])->name('booking.cancel');
                Route::get('/booking/payment/{id}', [SalesExecutiveBookingController::class, 'getPayment'])->name('booking.payment.get');
                Route::post('/booking/payment/update', [SalesExecutiveBookingController::class, 'updatePayment'])->name('booking.payment.update');
                Route::post('/booking/save-finance-payment', [SalesExecutiveBookingController::class, 'saveFinancePayment'])->name('booking.save-finance-payment');
                Route::post('/booking/payment-delete', [SalesExecutiveBookingController::class, 'deletePayment'])->name('booking.payment.delete');

                Route::get('/new-chassis-allot/{encryptedId}', [SalesExecutiveBookingController::class, 'newChassisAllot'])->name('new-chassis-allot');
                Route::post('/new-chassis-allot/store', [SalesExecutiveBookingController::class, 'newChassisAllotStore'])->name('new-chassis-allot.store');

                // booking refund
                Route::get('/booking-refund', [SalesExecutiveLeadController::class, 'bookingRefund'])->name('booking-refund');
                Route::get('/booking-refund/data', [SalesExecutiveLeadController::class, 'bookingRefundData'])->name('booking-refund.data');
                Route::post('/booking-refund/store', [SalesExecutivePaymentController::class, 'bookingRefundSave'])->name('booking-refund.store');
                Route::get('/booking-balance/payment-history/{id}', [SalesExecutivePaymentController::class, 'bookingBalacePaymentHistory'])->name('booking-balance.payment-history');

                Route::get('/vehicle-delivery', [SalesExecutiveBookingController::class, 'chassisAllocation'])->name('chassis-allocation');
                Route::post('/chassis-allocation/data', [SalesExecutiveBookingController::class, 'chassisAllocationGetData'])->name('chassis-allocation.data');
                Route::get('/chassis-allocation/select', [SalesExecutiveBookingController::class, 'chassisAllocationSelect'])->name('chassis-allocation.select');
                Route::post('/chassis-allocation/store', [SalesExecutiveBookingController::class, 'chassisAllocationStore'])->name('chassis-allocation.store');
                Route::get('/vehicle-delivery/view/{id}', [SalesExecutiveBookingController::class, 'vehicleDeliveryView'])->name('vehicle-delivery.view');

                // payment
                Route::get('/receipt', [SalesExecutivePaymentController::class, 'receiptView'])->name('receipt.index');
                Route::get('/receipt/data', [SalesExecutivePaymentController::class, 'receiptData'])->name('receipt.data');
                Route::post('/receipt/store', [SalesExecutivePaymentController::class, 'receiptSave'])->name('receipt.store');

                Route::get('/cash-receipt', [SalesExecutivePaymentController::class, 'cashReceiptView'])->name('cash-receipt.index');
                Route::get('/cash-receipt/data', [SalesExecutivePaymentController::class, 'cashReceiptData'])->name('cash-receipt.data');
                Route::post('/cash-receipt/store', [SalesExecutivePaymentController::class, 'cashReceiptSave'])->name('cash-receipt.store');
                Route::get('/bank-receipt', [SalesExecutivePaymentController::class, 'bankReceiptView'])->name('bank-receipt.index');
                Route::get('/bank-receipt/data', [SalesExecutivePaymentController::class, 'bankReceiptData'])->name('bank-receipt.data');
                Route::post('/bank-receipt/store', [SalesExecutivePaymentController::class, 'bankReceiptSave'])->name('bank-receipt.store');
                Route::get('/cash-receipt/unicode/{type}', [SalesExecutivePaymentController::class, 'codeGenerate'])->name('cash-receipt.unicode');

                Route::get('payment-rejected', [SalesExecutivePaymentController::class, 'paymentRejectedView'])->name('payment-rejected');
                Route::get('payment-rejected/data', [SalesExecutivePaymentController::class, 'paymentRejectedData'])->name('payment-rejected.data');

                // stock transfer
                Route::get('/vehicle-stock-transfer', [SalesExecutiveVehicleStockTransferController::class, 'index'])->name('vehicle-stock-transfer');
                Route::get('/vehicle-stock-transfer/data', [SalesExecutiveVehicleStockTransferController::class, 'getData'])->name('vehicle-stock-transfer.data');
                Route::get('/vehicle-stock-transfer-entry', [SalesExecutiveVehicleStockTransferController::class, 'add'])->name('vehicle-stock-transfer-entry');
                Route::post('/vehicle-stock-transfer/store', [SalesExecutiveVehicleStockTransferController::class, 'store'])->name('vehicle-stock-transfer.store');
                Route::get('/vehicle-stock-transfer/items/{id}', [SalesExecutiveVehicleStockTransferController::class, 'getItems'])->name('vehicle-stock-transfer.items');
                Route::get('/vehicle-stock-transfer/view/{id}', [SalesExecutiveVehicleStockTransferController::class, 'show'])->name('vehicle-stock-transfer.show');
                Route::post('/vehicle-stock-transfer/verify-item/{encId}', [SalesExecutiveVehicleStockTransferController::class, 'verifyItem'])->name('vehicle-stock-transfer.verify-item');
                Route::get('vehicle-stock-transfer/sub-dealer-variant-data/{purchasedetailsId}', [SalesExecutiveVehicleStockTransferController::class, 'getSubDealerVariantData'])->name('vehicle-stock-transfer.sub_dealer_variant_data');
                Route::get('/vehicle-stock-transfer/sub-dealer-price-dates/{purchasedetailsId}', [SalesExecutiveVehicleStockTransferController::class, 'getSubDealerPriceDates'])->name('vehicle-stock-transfer.sub-dealer-price-dates');
                Route::post('/purchase/check-duplicate-chassis-battery', [AccountantVehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('/vehicle-stock-transfer/edit/{id}', [SalesExecutiveVehicleStockTransferController::class, 'edit'])->name('vehicle-stock-transfer.edit');
                Route::post('/vehicle-stock-transfer/update/{id}', [SalesExecutiveVehicleStockTransferController::class, 'update'])->name('vehicle-stock-transfer.update');

                Route::get('/b2b-report', [SalesExecutiveVehicleStockTransferController::class, 'b2bReport'])->name('b2b-report');
                Route::get('/b2b-report/data', [SalesExecutiveVehicleStockTransferController::class, 'b2bReportGetData'])->name('b2b-report.data');
                Route::get('/b2b-report/details/data', [SalesExecutiveVehicleStockTransferController::class, 'b2bReportDetailsData'])->name('b2b-report-details.data');
                Route::get('/b2b-report/details/{id}', [SalesExecutiveVehicleStockTransferController::class, 'b2bReportDetails'])->name('b2b-report.details');

                // purchase
                Route::get('/grn-report', [SalesExecutivePurchaseController::class, 'index'])->name('grn-report');
                Route::get('/grn-report/data', [SalesExecutivePurchaseController::class, 'getData'])->name('grn-report.data');
                Route::post('/purchase/transport/update', [SalesExecutivePurchaseController::class, 'updateTransportDetails'])->name('purchase.transport.update');
                Route::get('/vehicle-purchase-item/{id}', [SalesExecutivePurchaseController::class, 'purchaseItemView'])->name('vehicle-purchase-item.view');
                Route::post('/vehicle-purchase-item/update/{id}', [SalesExecutivePurchaseController::class, 'purchaseDetailsUpdate'])->name('vehicle-purchase-item.update');
                Route::get('vehicle-purchase-item/view/{id}', [SalesExecutivePurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');

                // stock
                Route::get('/vehicle-stock-register', [SalesExecutiveStockController::class, 'index'])->name('vehicle-stock-register');
                Route::get('/vehicle-stock-register/data', [SalesExecutiveStockController::class, 'getData'])->name('vehicle-stock-register.data');

                Route::get('/direct-sales', [SalesExecutiveDirectsalesController::class, 'index'])->name('direct-sales');
                Route::get('/direct-sales/data', [SalesExecutiveDirectsalesController::class, 'getData'])->name('direct-sales.data');
                Route::get('/direct-sales-entry', [SalesExecutiveDirectsalesController::class, 'add'])->name('direct-sales-entry');
                Route::post('/direct-sales/store', [SalesExecutiveDirectsalesController::class, 'store'])->name('direct-sales.store');

                // event
                Route::get('/active-event', [SalesExecutiveEventController::class, 'index'])->name('active-event');
                Route::get('/active-event/data', [SalesExecutiveEventController::class, 'getData'])->name('active-event.data');
                Route::post('/event/photo/store', [SalesExecutiveEventController::class, 'photoStore'])->name('event.photo.store');
                Route::post('/event/video/store', [SalesExecutiveEventController::class, 'videoStore'])->name('event.video.store');
                Route::post('/event/expanse/store', [SalesExecutiveEventController::class, 'expanseStore'])->name('event.expanse.store');
            });

        Route::middleware('employee.role:vehicle_incharge')
            ->prefix('employee/vehicle-incharge')
            ->name('employee.vehicleincharge.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [VehicleInchargeDashboard::class, 'index'])->name('dashboard');

                // purchase
                Route::get('/grn-report', [VehicleInchargeVehiclePurchaseController::class, 'index'])->name('grn-report');
                Route::get('/grn-report/data', [VehicleInchargeVehiclePurchaseController::class, 'getData'])->name('grn-report.data');
                Route::post('/purchase/transport/update', [VehicleInchargeVehiclePurchaseController::class, 'updateTransportDetails'])->name('purchase.transport.update');
                Route::get('/vehicle-purchase-item/{id}', [VehicleInchargeVehiclePurchaseController::class, 'purchaseItemView'])->name('vehicle-purchase-item.view');
                Route::post('/vehicle-purchase-item/update/{id}', [VehicleInchargeVehiclePurchaseController::class, 'purchaseDetailsUpdate'])->name('vehicle-purchase-item.update');
                Route::get('vehicle-purchase-item/view/{id}', [VehicleInchargeVehiclePurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');
            });

        Route::middleware('employee.role:accountant')
            ->prefix('employee/accountant')
            ->name('employee.accountant.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [AccountantDashboard::class, 'index'])->name('dashboard');

                // create account
                Route::get('/create-account', [AccountantUseraccountController::class, 'index'])->name('create-account.index');
                Route::get('/create-account/data', [AccountantUseraccountController::class, 'getData'])->name('create-account.data');
                Route::post('/user-create-account/store', [AccountantUseraccountController::class, 'store'])->name('user-create-account.store');
                Route::get('/user-create-account/edit/{id}', [AccountantUseraccountController::class, 'edit'])->name('user-create-account.edit');
                Route::post('/user-create-account/update/{id}', [AccountantUseraccountController::class, 'update'])->name('user-create-account.update');
                Route::get('/user-create-account', [AccountantUseraccountController::class, 'add'])->name('user-create-account.add');
                Route::get('/user-create-account/group/{id}', [AccountantUseraccountController::class, 'createAccount'])->name('user-create-account.group');
                Route::get('/user-create-account/chcckState/{id}', [AccountantUseraccountController::class, 'chcckState'])->name('user-create-account.chcckState');
                Route::get('/create-account/group-account-list/{id}', [AccountantUseraccountController::class, 'getGroupAccountList'])->name('create-account.group-account-list');
                Route::get('/create-account/customer-list', [AccountantUseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
                Route::get('/create-account/supplier-list', [AccountantUseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');
                Route::get('/create-account/account-list', [AccountantUseraccountController::class, 'getAccountList'])->name('create-account.account-list');

                // purchase
                Route::get('/vehicle-purchase', [AccountantVehiclePurchaseController::class, 'index'])->name('vehicle-purchase');
                Route::get('/vehicle-purchase/data', [AccountantVehiclePurchaseController::class, 'getData'])->name('vehicle-purchase.data');
                Route::post('/purchase/transport/update', [AccountantVehiclePurchaseController::class, 'updateTransportDetails'])->name('purchase.transport.update');
                Route::get('/vehicle-purchase-entry', [AccountantVehiclePurchaseController::class, 'add'])->name('vehicle-purchase-entry');
                Route::post('/vehicle-purchase-entry/store', [AccountantVehiclePurchaseController::class, 'store'])->name('vehicle-purchase-entry.store');
                Route::delete('/vehicle-purchase-entry/delete/{id}', [AccountantVehiclePurchaseController::class, 'destroy'])->name('vehicle-purchase-entry.destroy');
                Route::get('/vehicle-purchase-edit/{id}', [AccountantVehiclePurchaseController::class, 'edit'])->name('vehicle-purchase-edit');
                Route::post('/vehicle-purchase/update', [AccountantVehiclePurchaseController::class, 'update'])->name('vehicle-purchase.update');
                Route::get('/vehicle-purchase-item/{id}', [AccountantVehiclePurchaseController::class, 'purchaseItemView'])->name('vehicle-purchase-item.view');
                Route::post('/vehicle-purchase-item/update/{id}', [AccountantVehiclePurchaseController::class, 'purchaseDetailsUpdate'])->name('vehicle-purchase-item.update');
                Route::get('vehicle-purchase-item/view/{id}', [AccountantVehiclePurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');
                Route::post('/vehicle-purchase/gst-portal-update', [AccountantVehiclePurchaseController::class, 'updateGstPortalSubmission'])->name('vehicle-purchase.gst-portal-update');
                Route::post('/purchase/check-duplicate-chassis-battery', [AccountantVehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('/purchase-order', [AccountantVehiclePurchaseController::class, 'purchaseOrder'])->name('purchase-order');
                Route::get('/purchase-order/data', [AccountantVehiclePurchaseController::class, 'purchaseOrderData'])->name('purchase-order.data');
                Route::get('/purchase-order-details/{id}/{qty}', [AccountantVehiclePurchaseController::class, 'purchaseOrderDetails'])->name('purchase-order-details');
                Route::get('/purchase-order-details/data', [AccountantVehiclePurchaseController::class, 'purchaseOrderDetailsData'])->name('purchase-order-details.data');
                Route::get('/vehicle-serial-register', [AccountantVehiclePurchaseController::class, 'vehicleSerialRegister'])->name('vehicle-serial-register');
                Route::get('/vehicle-serial-register/data', [AccountantVehiclePurchaseController::class, 'vehicleSerialRegisterData'])->name('vehicle-serial-register.data');

                Route::get('/create-item/get-items', [VehicleitemController::class, 'employeeGetItems'])->name('vehicle-item-get');
                Route::get('/vehicle-purchase-order/get-data', [VehiclePurchaseOrderController::class, 'orderData'])->name('vehicle-purchase-order.get-data');

                Route::get('/purchase-register', [AccountantPurchaseRegisterController::class, 'index'])->name('purchase-register');
                Route::get('/purchase-register-data', [AccountantPurchaseRegisterController::class, 'getData'])->name('purchase-register.data');

                // accessories purchase
                Route::get('/purchase-accessories-register', [AccountantAccessoriespurchaseController::class, 'index'])->name('purchase-accessories-register');
                Route::get('/accessories-purchase-entry', [AccountantAccessoriespurchaseController::class, 'add'])->name('accessories-purchase-entry');
                Route::post('/accessories-purchase-entry/store', [AccountantAccessoriespurchaseController::class, 'store'])->name('accessories-purchase-entry.store');
                Route::get('/purchase-accessories-register/data', [AccountantAccessoriespurchaseController::class, 'getData'])->name('purchase-accessories-register.data');
                Route::get('/accessories-purchase-item/{id}', [AccountantAccessoriespurchaseController::class, 'purchaseItemView'])->name('accessories-purchase-item.view');
                Route::post('/accessories-purchase/transport/update', [AccountantAccessoriespurchaseController::class, 'updateTransportDetails'])->name('accessories-purchase.transport.update');
                Route::post('/accessories-purchase-item/update/{id}', [AccountantAccessoriespurchaseController::class, 'purchaseDetailsUpdate'])->name('accessories-purchase-item.update');
                Route::post('/accessories-purchase/gst-portal-update', [AccountantAccessoriespurchaseController::class, 'updateGstPortalSubmission'])->name('accessories-purchase.gst-portal-update');
                Route::get('/accessories-item/check-code/{id}/{code}', [AccountantAccessoriespurchaseController::class, 'checkCode']);
                Route::get('/accessories-stock-report', [AccountantAccessoriespurchaseController::class, 'accessoriesStockReport'])->name('accessories-stock-report');
                Route::get('/accessories-stock-report/data', [AccountantAccessoriespurchaseController::class, 'accessoriesStockReportData'])->name('accessories-stock-report.data');
                Route::get('/accessories-stock-report-details/data', [AccountantAccessoriespurchaseController::class, 'accessoriesStockReportDetailsData'])->name('accessories-stock-report-details.data');
                Route::get('/accessories-stock-report-details/{id}', [AccountantAccessoriespurchaseController::class, 'accessoriesStockReportDetails'])->name('accessories-stock-report-details');
                Route::get('/accessories-stock-details/modal', [AccountantAccessoriespurchaseController::class, 'accessoriesStockModalData'])->name('accessories-stock-details.modal');
                Route::get('/accessories-register', [AccountantAccessoriespurchaseController::class, 'accessoriesRegister'])->name('accessories-register');
                Route::get('/accessories-register/data', [AccountantAccessoriespurchaseController::class, 'accessoriesRegisterData'])->name('accessories-register.date');

                // spare-part purchase
                Route::get('/purchase-spare-part-register', [AccountantSparepartpurchaseController::class, 'index'])->name('purchase-spare-part-register');
                Route::get('/spare-part-purchase-entry', [AccountantSparepartpurchaseController::class, 'add'])->name('spare-part-purchase-entry');
                Route::post('/spare-part-purchase-entry/store', [AccountantSparepartpurchaseController::class, 'store'])->name('spare-part-purchase-entry.store');
                Route::get('/purchase-spare-part-register/data', [AccountantSparepartpurchaseController::class, 'getData'])->name('purchase-spare-part-register.data');
                Route::get('/spare-part-purchase-item/{id}', [AccountantSparepartpurchaseController::class, 'purchaseItemView'])->name('spare-part-purchase-item.view');
                Route::post('/spare-part-purchase/transport/update', [AccountantSparepartpurchaseController::class, 'updateTransportDetails'])->name('spare-part-purchase.transport.update');
                Route::post('/spare-part-purchase-item/update/{id}', [AccountantSparepartpurchaseController::class, 'purchaseDetailsUpdate'])->name('spare-part-purchase-item.update');
                Route::post('/spare-part-purchase/gst-portal-update', [AccountantSparepartpurchaseController::class, 'updateGstPortalSubmission'])->name('spare-part-purchase.gst-portal-update');
                Route::get('/spare-part-item/check-code/{id}/{code}', [AccountantSparepartpurchaseController::class, 'checkCode']);

                Route::get('/spare-part-purchase-edit/{id}', [AccountantSparepartpurchaseController::class, 'edit'])->name('spare-part-purchase.edit');
                Route::post('/spare-part-purchase-update', [AccountantSparepartpurchaseController::class, 'update'])->name('spare-part-purchase.update');

                Route::get('/spare-part-stock-report', [AccountantSparepartpurchaseController::class, 'sparePartStockReport'])->name('spare-part-stock-report');
                Route::get('/spare-part-stock-report/data', [AccountantSparepartpurchaseController::class, 'sparePartStockReportData'])->name('spare-part-stock-report.data');
                Route::get('/spare-part-stock-report-details/data', [AccountantSparepartpurchaseController::class, 'sparePartStockReportDetailsData'])->name('spare-part-stock-report-details.data');
                Route::get('/spare-part-stock-report-details/{id}', [AccountantSparepartpurchaseController::class, 'sparePartStockReportDetails'])->name('spare-part-stock-report-details');
                Route::get('/spare-part-stock-report/variants/{id}', [AccountantSparepartpurchaseController::class, 'sparePartItemVariants'])->name('spare-part-stock-report.variants');

                Route::get('/vehicle-delivery', [AccountantBookingController::class, 'chassisAllocation'])->name('vehicle-delivery');
                Route::get('/vehicle-delivery/data', [AccountantBookingController::class, 'chassisAllocationGetData'])->name('vehicle-delivery.data');
                Route::get('/vehicle-delivery/view/{id}', [AccountantBookingController::class, 'vehicleDeliveryView'])->name('vehicle-delivery.view');

                Route::get('/sales-register', [AccountantSalesRegisterController::class, 'index'])->name('sales-register');
                Route::get('/sales-register-data', [AccountantSalesRegisterController::class, 'getData'])->name('sales-register.data');

                // Sales
                Route::get('/get-booking-details/{id}', [SalesManagerBookingController::class, 'getBookingDetails'])->name('get-booking-details');
                Route::get('/sales-invoice', [AccountantSalesController::class, 'index'])->name('sales-invoice');
                Route::get('/sales-invoice/data', [AccountantSalesController::class, 'getData'])->name('sales-invoice.data');
                Route::get('/create-sales-invoice', [AccountantSalesController::class, 'addSalesInvoice'])->name('create-sales-invoice');
                Route::post('/sales-invoice/store', [AccountantSalesController::class, 'store'])->name('sales-invoice.store');

                // payment
                Route::get('/payment', [AccountantPaymentController::class, 'paymentView'])->name('payment.index');
                Route::get('/payment/data', [AccountantPaymentController::class, 'paymentData'])->name('payment.data');
                Route::post('/payment/store', [AccountantPaymentController::class, 'paymentSave'])->name('payment.store');
                Route::get('/payment-edit-data/{id}',  [AccountantPaymentController::class, 'paymentEditData'])->name('payment.edit-data');
                Route::post('/payment-update/{id}',    [AccountantPaymentController::class, 'paymentUpdate'])->name('payment.update');
                Route::post('/payment-delete/{id}',    [AccountantPaymentController::class, 'paymentDelete'])->name('payment.delete');

                // receipt
                Route::get('/receipt', [AccountantPaymentController::class, 'receiptView'])->name('receipt.index');
                Route::get('/receipt/data', [AccountantPaymentController::class, 'receiptData'])->name('receipt.data');
                Route::post('/receipt/store', [AccountantPaymentController::class, 'receiptSave'])->name('receipt.store');
                Route::get('/receipt-edit-data/{id}',  [AccountantPaymentController::class, 'receiptEditData'])->name('receipt.edit-data');
                Route::post('/receipt-update/{id}',    [AccountantPaymentController::class, 'receiptUpdate'])->name('receipt.update');
                Route::post('/receipt-delete/{id}',    [AccountantPaymentController::class, 'receiptDelete'])->name('receipt.delete');

                Route::get('/cash-receipt', [AccountantPaymentController::class, 'cashReceiptView'])->name('cash-receipt.index');
                Route::get('/cash-receipt/data', [AccountantPaymentController::class, 'cashReceiptData'])->name('cash-receipt.data');
                Route::post('/cash-receipt/store', [AccountantPaymentController::class, 'cashReceiptSave'])->name('cash-receipt.store');
                Route::get('/cash-payment', [AccountantPaymentController::class, 'cashPaymentView'])->name('cash-payment.index');
                Route::get('/cash-payment/data', [AccountantPaymentController::class, 'cashPaymentData'])->name('cash-payment.data');
                Route::post('/cash-payment/store', [AccountantPaymentController::class, 'cashPaymentSave'])->name('cash-payment.store');
                Route::get('/bank-receipt', [AccountantPaymentController::class, 'bankReceiptView'])->name('bank-receipt.index');
                Route::get('/bank-receipt/data', [AccountantPaymentController::class, 'bankReceiptData'])->name('bank-receipt.data');
                Route::post('/bank-receipt/store', [AccountantPaymentController::class, 'bankReceiptSave'])->name('bank-receipt.store');
                Route::get('/bank-payment', [AccountantPaymentController::class, 'bankPaymentView'])->name('bank-payment.index');
                Route::get('/bank-payment/data', [AccountantPaymentController::class, 'bankPaymentData'])->name('bank-payment.data');
                Route::post('/bank-payment/store', [AccountantPaymentController::class, 'bankPaymentSave'])->name('bank-payment.store');

                Route::get('/contra', [AccountantPaymentController::class, 'contraView'])->name('contra.index');
                Route::post('/contra/store', [AccountantPaymentController::class, 'contraSave'])->name('contra.store');
                Route::get('/contra/data', [AccountantPaymentController::class, 'contraData'])->name('contra.data');
                Route::get('/contra-edit-data/{id}', [AccountantPaymentController::class, 'contraEditData'])->name('contra.edit-data');
                Route::post('/contra-update/{id}',   [AccountantPaymentController::class, 'contraUpdate'])->name('contra.update');
                Route::post('/contra-delete/{id}',   [AccountantPaymentController::class, 'contraDelete'])->name('contra.delete');

                Route::get('/cash-receipt/unicode/{type}', [AccountantPaymentController::class, 'codeGenerate'])->name('cash-receipt.unicode');
                Route::get('/lead-payment_history/{id}', [AccountantPaymentController::class, 'leadPaymentHistory'])->name('lead-payment-history.leadPaymentHistory');
                Route::get('/cash-book', [AccountantPaymentController::class, 'cashBook'])->name('cash-book');
                Route::get('/cash-book/data', [AccountantPaymentController::class, 'cashBookData'])->name('cash-book.data');
                Route::get('/bank-book', [AccountantPaymentController::class, 'bankBook'])->name('bank-book');
                Route::get('/bank-book/data', [AccountantPaymentController::class, 'bankBookData'])->name('bank-book.data');
                Route::get('/journal-entries', [AccountantPaymentController::class, 'journalEntries'])->name('journal-entries');
                Route::post('/journal-entries/store', [AccountantPaymentController::class, 'journalEntriesSave'])->name('journal-entries.store');
                Route::get('/journal-entries/data', [AccountantPaymentController::class, 'journalEntriesData'])->name('journal-entries.data');
                Route::get('/voucher/preview/{id}', [AccountantPaymentController::class, 'preview'])->name('voucher.preview');
                Route::get('/cash-bank-payment/edit/{id}', [AccountantPaymentController::class, 'cashBankPaymentEdit'])->name('cash-bank-payment.edit');
                Route::post('/cash-bank-payment/invoice-upload/{id}', [AccountantPaymentController::class, 'cashBankPaymentInvoiceUpload'])->name('cash-bank-payment.invoice-upload');
                Route::get('/payment/purchase-bills', [AccountantPaymentController::class, 'purchaseBillList'])->name('payment.purchase-bills');
                Route::get('/payment/sales-bills', [AccountantPaymentController::class, 'salesBillList'])->name('payment.sales-bills');

                Route::get('payment-pending', [AccountantPaymentController::class, 'paymentPendingView'])->name('payment-pending');
                Route::get('payment-pending/data', [AccountantPaymentController::class, 'paymentPendingData'])->name('payment-pending.data');
                Route::get('payment-approval', [AccountantPaymentController::class, 'paymentApprovalView'])->name('payment-approval');
                Route::get('payment-approval/data', [AccountantPaymentController::class, 'paymentApprovalData'])->name('payment-approval.data');
                Route::post('payment-approval/verify/{id}', [AccountantPaymentController::class, 'paymentVerify'])->name('payment-approval.verify');
                Route::post('payment-approval/reject/{id}', [AccountantPaymentController::class, 'paymentReject'])->name('payment-approval.reject');
                Route::get('payment-rejected', [AccountantPaymentController::class, 'paymentRejectedView'])->name('payment-rejected');
                Route::get('payment-rejected/data', [AccountantPaymentController::class, 'paymentRejectedData'])->name('payment-rejected.data');

                Route::get('payment-deleted', [AccountantPaymentController::class, 'paymentDeletedView'])->name('payment-deleted');
                Route::get('payment-deleted/data', [AccountantPaymentController::class, 'paymentDeletedData'])->name('payment-deleted.data');

                // ladger report
                Route::get('/ladger-report', [AccountantLadgerController::class, 'index'])->name('ladger.index');
                Route::get('/ladger-report-data', [AccountantLadgerController::class, 'getData'])->name('ladger.data');
                Route::get('/ladger-details/{encrypted_id}', [AccountantLadgerController::class, 'details'])->name('ladger.details');
                Route::get('/ladger-details-report-data', [AccountantLadgerController::class, 'getDetailsData'])->name('ladger-details.data');

                Route::get('/direct-sales', [AccountantDirectsalesController::class, 'index'])->name('direct-sales');
                Route::get('/direct-sales/data', [AccountantDirectsalesController::class, 'getData'])->name('direct-sales.data');
                Route::get('/direct-sales-entry', [AccountantDirectsalesController::class, 'add'])->name('direct-sales-entry');
                Route::post('/direct-sales/store', [AccountantDirectsalesController::class, 'store'])->name('direct-sales.store');
            });

        Route::middleware('employee.role:rto')
            ->prefix('employee/rto')
            ->name('employee.rto.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [RTODashboard::class, 'index'])->name('dashboard');

                Route::get('/vehicle-delivery', [RTOBookingController::class, 'chassisAllocation'])->name('vehicle-delivery');
                Route::get('/vehicle-delivery/data', [RTOBookingController::class, 'chassisAllocationGetData'])->name('vehicle-delivery.data');
                Route::get('/vehicle-delivery/view/{id}', [RTOBookingController::class, 'vehicleDeliveryView'])->name('vehicle-delivery.view');
                Route::post('/rto-document-add/store', [RTOBookingController::class, 'rtoDocumentAdd'])->name('rto-document-add.store');

                Route::get('/rto-register', [RTOBookingController::class, 'rtoRegister'])->name('rto-register');
                Route::post('/rto-register/data', [RTOBookingController::class, 'rtoRegisterGetData'])->name('rto-register.data');

                // purchase
                Route::get('/vehicle-purchase', [RTOVehiclePurchaseController::class, 'index'])->name('vehicle-purchase');
                Route::get('/vehicle-purchase/data', [RTOVehiclePurchaseController::class, 'getData'])->name('vehicle-purchase.data');
                Route::post('/purchase/transport/update', [RTOVehiclePurchaseController::class, 'updateTransportDetails'])->name('purchase.transport.update');
                Route::get('/vehicle-purchase-entry', [RTOVehiclePurchaseController::class, 'add'])->name('vehicle-purchase-entry');
                Route::post('/vehicle-purchase-entry/store', [RTOVehiclePurchaseController::class, 'store'])->name('vehicle-purchase-entry.store');
                Route::delete('/vehicle-purchase-entry/delete/{id}', [RTOVehiclePurchaseController::class, 'destroy'])->name('vehicle-purchase-entry.destroy');
                Route::get('/vehicle-purchase-edit/{id}', [RTOVehiclePurchaseController::class, 'edit'])->name('vehicle-purchase-edit');
                Route::post('/vehicle-purchase/update', [RTOVehiclePurchaseController::class, 'update'])->name('vehicle-purchase.update');
                Route::get('/vehicle-purchase-item/{id}', [RTOVehiclePurchaseController::class, 'purchaseItemView'])->name('vehicle-purchase-item.view');
                Route::post('/vehicle-purchase-item/update/{id}', [RTOVehiclePurchaseController::class, 'purchaseDetailsUpdate'])->name('vehicle-purchase-item.update');
                Route::get('vehicle-purchase-item/view/{id}', [RTOVehiclePurchaseController::class, 'purchaseDetailsView'])->name('purchase-item.details.view');
                Route::post('/vehicle-purchase/gst-portal-update', [RTOVehiclePurchaseController::class, 'updateGstPortalSubmission'])->name('vehicle-purchase.gst-portal-update');
                Route::post('/purchase/check-duplicate-chassis-battery', [RTOVehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('/purchase-order', [RTOVehiclePurchaseController::class, 'purchaseOrder'])->name('purchase-order');
                Route::get('/purchase-order/data', [RTOVehiclePurchaseController::class, 'purchaseOrderData'])->name('purchase-order.data');
                Route::get('/purchase-order-details/{id}/{qty}', [RTOVehiclePurchaseController::class, 'purchaseOrderDetails'])->name('purchase-order-details');
                Route::get('/purchase-order-details/data', [RTOVehiclePurchaseController::class, 'purchaseOrderDetailsData'])->name('purchase-order-details.data');
                Route::get('/vehicle-serial-register', [RTOVehiclePurchaseController::class, 'vehicleSerialRegister'])->name('vehicle-serial-register');
                Route::get('/vehicle-serial-register/data', [RTOVehiclePurchaseController::class, 'vehicleSerialRegisterData'])->name('vehicle-serial-register.data');

                // accessories purchase
                Route::get('/purchase-accessories-register', [RTOAccessoriespurchaseController::class, 'index'])->name('purchase-accessories-register');
                Route::get('/accessories-purchase-entry', [RTOAccessoriespurchaseController::class, 'add'])->name('accessories-purchase-entry');
                Route::post('/accessories-purchase-entry/store', [RTOAccessoriespurchaseController::class, 'store'])->name('accessories-purchase-entry.store');
                Route::get('/purchase-accessories-register/data', [RTOAccessoriespurchaseController::class, 'getData'])->name('purchase-accessories-register.data');
                Route::get('/accessories-purchase-item/{id}', [RTOAccessoriespurchaseController::class, 'purchaseItemView'])->name('accessories-purchase-item.view');
                Route::post('/accessories-purchase/transport/update', [RTOAccessoriespurchaseController::class, 'updateTransportDetails'])->name('accessories-purchase.transport.update');
                Route::post('/accessories-purchase-item/update/{id}', [RTOAccessoriespurchaseController::class, 'purchaseDetailsUpdate'])->name('accessories-purchase-item.update');
                Route::post('/accessories-purchase/gst-portal-update', [RTOAccessoriespurchaseController::class, 'updateGstPortalSubmission'])->name('accessories-purchase.gst-portal-update');
                Route::get('/accessories-item/check-code/{id}/{code}', [RTOAccessoriespurchaseController::class, 'checkCode']);

                // vehicle purchase order
                Route::get('/vehicle-purchase-order', [RTOVehiclePurchaseOrderController::class, 'index'])->name('vehicle-purchase-order');
                Route::get('/vehicle-purchase-order/data', [RTOVehiclePurchaseOrderController::class, 'getData'])->name('vehicle-purchase-order.data');
                Route::get('/vehicle-purchase-order-add', [RTOVehiclePurchaseOrderController::class, 'add'])->name('vehicle-purchase-order-add');
                Route::post('/vehicle-purchase-order/store', [RTOVehiclePurchaseOrderController::class, 'store'])->name('vehicle-purchase-order.store');
                Route::get('/vehicle-purchase-order-edit/{id}', [RTOVehiclePurchaseOrderController::class, 'edit'])->name('vehicle-purchase-order-edit');
                Route::post('/vehicle-purchase-order/update', [RTOVehiclePurchaseOrderController::class, 'update'])->name('vehicle-purchase-order.update');
                Route::get('/vehicle-purchase-order/get-data', [RTOVehiclePurchaseOrderController::class, 'orderData'])->name('vehicle-purchase-order.get-data');

                // accessories purchase order
                Route::get('/accessories-purchase-order', [RTOAccessoriesPurchaseOrderController::class, 'index'])->name('accessories-purchase-order');
                Route::get('/accessories-purchase-order/data', [RTOAccessoriesPurchaseOrderController::class, 'getData'])->name('accessories-purchase-order.data');
                Route::get('/accessories-purchase-order-add', [RTOAccessoriesPurchaseOrderController::class, 'add'])->name('accessories-purchase-order-add');
                Route::post('/accessories-purchase-order/store', [RTOAccessoriesPurchaseOrderController::class, 'store'])->name('accessories-purchase-order.store');
                Route::get('/accessories-purchase-order-edit/{id}', [RTOAccessoriesPurchaseOrderController::class, 'edit'])->name('accessories-purchase-order-edit');
                Route::post('/accessories-purchase-order/update', [RTOAccessoriesPurchaseOrderController::class, 'update'])->name('accessories-purchase-order.update');
                Route::get('/accessories-purchase-order/get-data', [RTOAccessoriesPurchaseOrderController::class, 'orderData'])->name('accessories-purchase-order.get-data');

                Route::get('/grn-approval', [RTOGrnApprovalController::class, 'index'])->name('grn-approval');
                Route::get('/grn-approval/data', [RTOGrnApprovalController::class, 'getData'])->name('grn-approval.data');
                Route::get('/grn-approval/{id}', [RTOGrnApprovalController::class, 'show'])->name('grn-approval.show');
                Route::post('/grn-approval/{id}/approve', [RTOGrnApprovalController::class, 'approve'])->name('grn-approval.approve');

                // stock transfer
                Route::get('/vehicle-stock-transfer', [RTOVehicleStockTransferController::class, 'index'])->name('vehicle-stock-transfer');
                Route::get('/vehicle-stock-transfer/data', [RTOVehicleStockTransferController::class, 'getData'])->name('vehicle-stock-transfer.data');
                Route::get('/vehicle-stock-transfer-entry', [RTOVehicleStockTransferController::class, 'add'])->name('vehicle-stock-transfer-entry');
                Route::post('/vehicle-stock-transfer/store', [RTOVehicleStockTransferController::class, 'store'])->name('vehicle-stock-transfer.store');
                Route::get('/vehicle-stock-transfer/items/{id}', [RTOVehicleStockTransferController::class, 'getItems'])->name('vehicle-stock-transfer.items');
                Route::get('/vehicle-stock-transfer/view/{id}', [RTOVehicleStockTransferController::class, 'show'])->name('vehicle-stock-transfer.show');
                Route::post('/vehicle-stock-transfer/verify-item/{encId}', [RTOVehicleStockTransferController::class, 'verifyItem'])->name('vehicle-stock-transfer.verify-item');
                Route::get('vehicle-stock-transfer/sub-dealer-variant-data/{purchasedetailsId}', [RTOVehicleStockTransferController::class, 'getSubDealerVariantData'])->name('vehicle-stock-transfer.sub_dealer_variant_data');
                Route::get('/vehicle-stock-transfer/sub-dealer-price-dates/{purchasedetailsId}', [RTOVehicleStockTransferController::class, 'getSubDealerPriceDates'])->name('vehicle-stock-transfer.sub-dealer-price-dates');
                Route::post('/purchase/check-duplicate-chassis-battery', [AccountantVehiclePurchaseController::class, 'checkDuplicateChassisBattery'])->name('purchase.check_duplicate_chassis_battery');
                Route::get('/vehicle-stock-transfer/edit/{id}', [RTOVehicleStockTransferController::class, 'edit'])->name('vehicle-stock-transfer.edit');
                Route::post('/vehicle-stock-transfer/update/{id}', [RTOVehicleStockTransferController::class, 'update'])->name('vehicle-stock-transfer.update');

                Route::get('/vehicle-stock-approval', [RTOVehicleStockTransferController::class, 'approvalIndex'])->name('vehicle-stock-approval');
                Route::get('/vehicle-stock-approval/data', [RTOVehicleStockTransferController::class, 'approvalGetData'])->name('vehicle-stock-approval.data');
                Route::get('/vehicle-stock-approval/view/{id}', [RTOVehicleStockTransferController::class, 'approvalShow'])->name('vehicle-stock-approval.show');

                Route::get('/b2b-report', [RTOVehicleStockTransferController::class, 'b2bReport'])->name('b2b-report');
                Route::get('/b2b-report/data', [RTOVehicleStockTransferController::class, 'b2bReportGetData'])->name('b2b-report.data');
                Route::get('/b2b-report/details/data', [RTOVehicleStockTransferController::class, 'b2bReportDetailsData'])->name('b2b-report-details.data');
                Route::get('/b2b-report/details/{id}', [RTOVehicleStockTransferController::class, 'b2bReportDetails'])->name('b2b-report.details');

                Route::get('/direct-sales', [RTODirectsalesController::class, 'index'])->name('direct-sales');
                Route::get('/direct-sales/data', [RTODirectsalesController::class, 'getData'])->name('direct-sales.data');
                Route::get('/direct-sales-entry', [RTODirectsalesController::class, 'add'])->name('direct-sales-entry');
                Route::post('/direct-sales/store', [RTODirectsalesController::class, 'store'])->name('direct-sales.store');
            });

        Route::middleware('employee.role:workshop_manager')
            ->prefix('employee/workshop-manager')
            ->name('employee.workshopmanager.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [WorkShopManagerDashboard::class, 'index'])->name('dashboard');

                // create account
                Route::get('/create-account', [WorkShopManagerUseraccountController::class, 'index'])->name('create-account.index');
                Route::get('/create-account/data', [WorkShopManagerUseraccountController::class, 'getData'])->name('create-account.data');
                Route::post('/user-create-account/store', [WorkShopManagerUseraccountController::class, 'store'])->name('user-create-account.store');
                Route::get('/user-create-account/edit/{id}', [WorkShopManagerUseraccountController::class, 'edit'])->name('user-create-account.edit');
                Route::post('/user-create-account/update/{id}', [WorkShopManagerUseraccountController::class, 'update'])->name('user-create-account.update');
                Route::get('/user-create-account', [WorkShopManagerUseraccountController::class, 'add'])->name('user-create-account.add');
                Route::get('/user-create-account/group/{id}', [WorkShopManagerUseraccountController::class, 'createAccount'])->name('user-create-account.group');
                Route::get('/user-create-account/chcckState/{id}', [WorkShopManagerUseraccountController::class, 'chcckState'])->name('user-create-account.chcckState');
                Route::get('/create-account/group-account-list/{id}', [WorkShopManagerUseraccountController::class, 'getGroupAccountList'])->name('create-account.group-account-list');
                Route::get('/create-account/customer-list', [WorkShopManagerUseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
                Route::get('/create-account/supplier-list', [WorkShopManagerUseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');
                Route::get('/create-account/sales-list', [WorkShopManagerUseraccountController::class, 'getSalesAccountList'])->name('create-account.sales-list');

                // labour-code
                Route::get('/labour-code', [WorkShopManagerLabourCodeController::class, 'index'])->name('labour-code.index');
                Route::get('/labour-code/data', [WorkShopManagerLabourCodeController::class, 'getData'])->name('labour-code.data');
                Route::post('/labour-code/store', [WorkShopManagerLabourCodeController::class, 'store'])->name('labour-code.store');
                Route::get('/labour-code/edit/{id}', [WorkShopManagerLabourCodeController::class, 'edit'])->name('labour-code.edit');
                Route::post('/labour-code/update/{id}', [WorkShopManagerLabourCodeController::class, 'update'])->name('labour-code.update');
                Route::delete('/labour-code/delete/{id}', [WorkShopManagerLabourCodeController::class, 'destroy'])->name('labour-code.delete');
                Route::get('/labour-code/get', [WorkShopManagerLabourCodeController::class, 'labourCodeGet'])->name('labour-code-get');

                // parts
                Route::get('/parts', [WorkShopManagerPartsCodeController::class, 'index'])->name('parts.index');
                Route::get('/parts/data', [WorkShopManagerPartsCodeController::class, 'getData'])->name('parts.data');
                Route::post('/parts/store', [WorkShopManagerPartsCodeController::class, 'store'])->name('parts.store');
                Route::get('/parts/edit/{id}', [WorkShopManagerPartsCodeController::class, 'edit'])->name('parts.edit');
                Route::post('/parts/update/{id}', [WorkShopManagerPartsCodeController::class, 'update'])->name('parts.update');
                Route::delete('/parts/delete/{id}', [WorkShopManagerPartsCodeController::class, 'destroy'])->name('parts.delete');
                Route::get('/parts/get', [WorkShopManagerPartsCodeController::class, 'partsGet'])->name('parts-get');

                // customer-voice
                Route::get('/customer-voice', [WorkShopManagerCustomerVoiceController::class, 'index'])->name('customer-voice.index');
                Route::get('/customer-voice/data', [WorkShopManagerCustomerVoiceController::class, 'getData'])->name('customer-voice.data');
                Route::post('/customer-voice/store', [WorkShopManagerCustomerVoiceController::class, 'store'])->name('customer-voice.store');
                Route::get('/customer-voice/edit/{id}', [WorkShopManagerCustomerVoiceController::class, 'edit'])->name('customer-voice.edit');
                Route::post('/customer-voice/update/{id}', [WorkShopManagerCustomerVoiceController::class, 'update'])->name('customer-voice.update');
                Route::delete('/customer-voice/delete/{id}', [WorkShopManagerCustomerVoiceController::class, 'destroy'])->name('customer-voice.delete');

                // complaint
                Route::get('/complaint', [WorkShopManagerComplaintController::class, 'index'])->name('complaint.index');
                Route::get('/complaint/data', [WorkShopManagerComplaintController::class, 'getData'])->name('complaint.data');
                Route::post('/complaint/store', [WorkShopManagerComplaintController::class, 'store'])->name('complaint.store');
                Route::get('/complaint/edit/{id}', [WorkShopManagerComplaintController::class, 'edit'])->name('complaint.edit');
                Route::post('/complaint/update/{id}', [WorkShopManagerComplaintController::class, 'update'])->name('complaint.update');
                Route::delete('/complaint/delete/{id}', [WorkShopManagerComplaintController::class, 'destroy'])->name('complaint.delete');

                // solution
                Route::get('/solution', [WorkShopManagerSolutionController::class, 'index'])->name('solution.index');
                Route::get('/solution/data', [WorkShopManagerSolutionController::class, 'getData'])->name('solution.data');
                Route::post('/solution/store', [WorkShopManagerSolutionController::class, 'store'])->name('solution.store');
                Route::get('/solution/edit/{id}', [WorkShopManagerSolutionController::class, 'edit'])->name('solution.edit');
                Route::post('/solution/update/{id}', [WorkShopManagerSolutionController::class, 'update'])->name('solution.update');
                Route::delete('/solution/delete/{id}', [WorkShopManagerSolutionController::class, 'destroy'])->name('solution.delete');
                Route::get('/solution/list', [WorkShopManagerSolutionController::class, 'solutionList'])->name('solution.list');

                // gate pass
                Route::get('/gate-pass', [WorkShopManagerGatepassController::class, 'index'])->name('gate-pass');
                Route::get('/gate-pass/data', [WorkShopManagerGatepassController::class, 'getData'])->name('gate-pass.data');
                Route::get('/gate-pass-entry', [WorkShopManagerGatepassController::class, 'add'])->name('gate-pass-entry');
                Route::post('/gate-pass/store', [WorkShopManagerGatepassController::class, 'store'])->name('gate-pass.store');
                Route::post('/gate-pass/upload-image', [WorkShopManagerGatepassController::class, 'uploadImage'])->name('gate-pass.upload-image');
                Route::get('/gate-pass/download-image',  [WorkShopManagerGatepassController::class, 'downloadImage'])->name('gate-pass.download-image');
                Route::get('/gate-pass/{id}', [WorkShopManagerGatepassController::class, 'show'])->name('gate-pass.show');
                Route::get('/gate-pass/edit/{id}',    [WorkShopManagerGatepassController::class, 'edit'])->name('gate-pass.edit');
                Route::post('/gate-pass/update/{id}', [WorkShopManagerGatepassController::class, 'update'])->name('gate-pass.update');

                // gate pass Out
                Route::get('/gate-pass-out', [WorkShopManagerGatepassController::class, 'gatePassOut'])->name('gate-pass-out');
                Route::get('/gate-pass-out/data', [WorkShopManagerGatepassController::class, 'getOutData'])->name('gate-pass-out.data');
                Route::get('/gate-pass-out/voices', [WorkShopManagerGatepassController::class, 'outVoices'])->name('gate-pass-out.voices');
                Route::get('/gate-pass-out-entry', [WorkShopManagerGatepassController::class, 'outAdd'])->name('gate-pass-out-entry');
                Route::post('/gate-pass-out/store', [WorkShopManagerGatepassController::class, 'outStore'])->name('gate-pass-out.store');

                Route::get('/gate-pass-approval',               [WorkShopManagerGatepassController::class, 'approvalIndex'])->name('gate-pass-approval');
                Route::get('/gate-pass-approval/data',          [WorkShopManagerGatepassController::class, 'approvalData'])->name('gate-pass-approval.data');
                Route::post('/gate-pass-approval/update-status', [WorkShopManagerGatepassController::class, 'updateApprovalStatus'])->name('gate-pass-approval.update-status');

                // appointment
                Route::get('/appointment', [WorkShopManagerAppointmentController::class, 'index'])->name('appointment');
                Route::get('/appointment/data', [WorkShopManagerAppointmentController::class, 'getData'])->name('appointment.data');
                Route::get('/appointment-entry', [WorkShopManagerAppointmentController::class, 'add'])->name('appointment-entry');
                Route::post('/appointment/store', [WorkShopManagerAppointmentController::class, 'store'])->name('appointment.store');
                Route::get('/appointment/search-party', [WorkShopManagerAppointmentController::class, 'searchParty'])->name('appointment.search');

                // job-card
                Route::get('/job-card', [WorkShopManagerJobCardController::class, 'index'])->name('job-card');
                Route::get('/job-card/data', [WorkShopManagerJobCardController::class, 'getData'])->name('job-card.data');
                Route::get('/create-job-card', [WorkShopManagerJobCardController::class, 'add'])->name('create-job-card');
                Route::get('/job-card/search-party', [WorkShopManagerJobCardController::class, 'searchParty'])->name('job-card.search');
                Route::get('/job-card/all-parties', [WorkShopManagerJobCardController::class, 'getAllParty'])->name('job-card.all-parties');
                Route::post('/job-card/store', [WorkShopManagerJobCardController::class, 'store'])->name('job-card.store');
                Route::get('/job-card/{id}', [WorkShopManagerJobCardController::class, 'show'])->name('job-card.show');
                Route::get('/job-card/pdf/{id}', [WorkShopManagerJobCardController::class, 'jobCardPDF'])->name('job-card.pdf');
                Route::get('/get-job-card-details{id}', [WorkShopManagerJobCardController::class, 'getJobCardDetails'])->name('get-job-card-details');

                // spare part item
                Route::get('/spare-part-item', [WorkShopManagerSparepartitemController::class, 'index'])->name('spare-part-item');
                Route::get('/spare-part-item/data', [WorkShopManagerSparepartitemController::class, 'getData'])->name('spare-part-item.data');
                Route::post('/spare-part-item/store', [WorkShopManagerSparepartitemController::class, 'store'])->name('spare-part-item.store');
                Route::get('/spare-part-item/edit/{id}', [WorkShopManagerSparepartitemController::class, 'edit'])->name('spare-part-item.edit');
                Route::post('/spare-part-item/update/{id}', [WorkShopManagerSparepartitemController::class, 'update'])->name('spare-part-item.update');
                Route::delete('/spare-part-item/delete/{id}', [WorkShopManagerSparepartitemController::class, 'destroy'])->name('spare-part-item.delete');
                Route::get('/spare-part-item/list', [WorkShopManagerSparepartitemController::class, 'accessoriesItemList'])->name('spare-part-item.list');
                Route::get('/spare-part-item/get-items', [WorkShopManagerSparepartitemController::class, 'getItems'])->name('spare-part-item-get');
                Route::get('spare-part-item/get-by-barcode/{barcode}', [WorkShopManagerSparepartitemController::class, 'getItemByBarcode'])->name('spare-part-item.get-by-barcode');

                // ---- Barcode routes ----
                Route::get('/spare-part-item/generate-barcode', [WorkShopManagerSparepartitemController::class, 'getNextBarcode'])->name('spare-part-item.generate-barcode');
                Route::post('/spare-part-item/set-barcode/{id}', [WorkShopManagerSparepartitemController::class, 'setBarcode'])->name('spare-part-item.set-barcode');
                Route::post('/spare-part-item/auto-generate-barcode/{id}', [WorkShopManagerSparepartitemController::class, 'autoGenerateBarcode'])->name('spare-part-item.auto-generate-barcode');
                Route::post('/spare-part-item/bulk-generate-barcode', [WorkShopManagerSparepartitemController::class, 'bulkAutoGenerateBarcode'])->name('spare-part-item.bulk-generate-barcode');
                Route::get('/spare-part-item/barcode/{barcode}', [WorkShopManagerSparepartitemController::class, 'getItemByBarcode'])->name('spare-part-item.get-by-barcode');
                Route::get('/spare-part-item/barcode-manager', [WorkShopManagerSparepartitemController::class, 'barcodeManagerIndex'])->name('spare-part-item.barcode-manager');
                Route::get('/spare-part-item/barcode-manager/data', [WorkShopManagerSparepartitemController::class, 'barcodeManagerData'])->name('spare-part-item.barcode-manager-data');

                // spare-part purchase order
                Route::get('/spare-part-purchase-order', [WorkShopManagerSparepartPurchaseOrderController::class, 'index'])->name('spare-part-purchase-order');
                Route::get('/spare-part-purchase-order/data', [WorkShopManagerSparepartPurchaseOrderController::class, 'getData'])->name('spare-part-purchase-order.data');
                Route::get('/spare-part-purchase-order-add', [WorkShopManagerSparepartPurchaseOrderController::class, 'add'])->name('spare-part-purchase-order-add');
                Route::post('/spare-part-purchase-order/store', [WorkShopManagerSparepartPurchaseOrderController::class, 'store'])->name('spare-part-purchase-order.store');
                Route::get('/spare-part-purchase-order-edit/{id}', [WorkShopManagerSparepartPurchaseOrderController::class, 'edit'])->name('spare-part-purchase-order-edit');
                Route::post('/spare-part-purchase-order/update', [WorkShopManagerSparepartPurchaseOrderController::class, 'update'])->name('spare-part-purchase-order.update');
                Route::get('/spare-part-purchase-order/get-data', [WorkShopManagerSparepartPurchaseOrderController::class, 'orderData'])->name('spare-part-purchase-order.get-data');
                Route::get('/spare-part-purchase-order/details/{encryptedId}', [WorkShopManagerSparepartPurchaseOrderController::class, 'details'])->name('spare-part-purchase-order.details');

                // spare-part purchase
                Route::get('/purchase-spare-part-register', [WorkShopManagerSparepartpurchaseController::class, 'index'])->name('purchase-spare-part-register');
                Route::get('/spare-part-purchase-entry', [WorkShopManagerSparepartpurchaseController::class, 'add'])->name('spare-part-purchase-entry');
                Route::post('/spare-part-purchase-entry/store', [WorkShopManagerSparepartpurchaseController::class, 'store'])->name('spare-part-purchase-entry.store');
                Route::get('/purchase-spare-part-register/data', [WorkShopManagerSparepartpurchaseController::class, 'getData'])->name('purchase-spare-part-register.data');
                Route::get('/spare-part-purchase-item/{id}', [WorkShopManagerSparepartpurchaseController::class, 'purchaseItemView'])->name('spare-part-purchase-item.view');
                Route::post('/spare-part-purchase/transport/update', [WorkShopManagerSparepartpurchaseController::class, 'updateTransportDetails'])->name('spare-part-purchase.transport.update');
                Route::post('/spare-part-purchase-item/update/{id}', [WorkShopManagerSparepartpurchaseController::class, 'purchaseDetailsUpdate'])->name('spare-part-purchase-item.update');
                Route::post('/spare-part-purchase/gst-portal-update', [WorkShopManagerSparepartpurchaseController::class, 'updateGstPortalSubmission'])->name('spare-part-purchase.gst-portal-update');
                Route::get('/spare-part-item/check-code/{id}/{code}', [WorkShopManagerSparepartpurchaseController::class, 'checkCode']);

                Route::get('/spare-part-purchase-edit/{id}', [WorkShopManagerSparepartpurchaseController::class, 'edit'])->name('spare-part-purchase.edit');
                Route::post('/spare-part-purchase-update', [WorkShopManagerSparepartpurchaseController::class, 'update'])->name('spare-part-purchase.update');

                Route::get('/spare-part-stock-report', [WorkShopManagerSparepartpurchaseController::class, 'sparePartStockReport'])->name('spare-part-stock-report');
                Route::get('/spare-part-stock-report/data', [WorkShopManagerSparepartpurchaseController::class, 'sparePartStockReportData'])->name('spare-part-stock-report.data');
                Route::get('/spare-part-stock-report-details/data', [WorkShopManagerSparepartpurchaseController::class, 'sparePartStockReportDetailsData'])->name('spare-part-stock-report-details.data');
                Route::get('/spare-part-stock-report-details/{id}', [WorkShopManagerSparepartpurchaseController::class, 'sparePartItemDetails'])->name('spare-part-stock-report-details');
                Route::get('/spare-part-stock-report/variants/{id}', [WorkShopManagerSparepartpurchaseController::class, 'sparePartItemVariants'])->name('spare-part-stock-report.variants');

                // spare-part sales
                Route::get('/spare-part/sales-register', [WorkShopManagerSparepartsalesController::class, 'index'])->name('spare-part.sales-register');
                Route::get('/spare-part/sales-register/data', [WorkShopManagerSparepartsalesController::class, 'getData'])->name('spare-part.sales-register.data');
                Route::get('/spare-part/sales-entry', [WorkShopManagerSparepartsalesController::class, 'add'])->name('spare-part.sales-entry');
                Route::post('/spare-part/sales-entry/store', [WorkShopManagerSparepartsalesController::class, 'store'])->name('spare-part.sales-entry.store');
                Route::get('spare-part/sales-entry/view/{encryptedId}', [WorkShopManagerSparepartsalesController::class, 'view'])->name('spare-part.sales-entry.view');
                Route::get('/spare-part/sales-register/print/{encryptedId}', [WorkShopManagerSparepartsalesController::class, 'print'])->name('spare-part.sales-register.print');
            });

        Route::middleware('employee.role:service_manager')
            ->prefix('employee/service-manager')
            ->name('employee.servicemanager.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [ServiceManagerDashboard::class, 'index'])->name('dashboard');

                // create account
                Route::get('/create-account', [ServiceManagerUseraccountController::class, 'index'])->name('create-account.index');
                Route::get('/create-account/data', [ServiceManagerUseraccountController::class, 'getData'])->name('create-account.data');
                Route::post('/user-create-account/store', [ServiceManagerUseraccountController::class, 'store'])->name('user-create-account.store');
                Route::get('/user-create-account/edit/{id}', [ServiceManagerUseraccountController::class, 'edit'])->name('user-create-account.edit');
                Route::post('/user-create-account/update/{id}', [ServiceManagerUseraccountController::class, 'update'])->name('user-create-account.update');
                Route::get('/user-create-account', [ServiceManagerUseraccountController::class, 'add'])->name('user-create-account.add');
                Route::get('/user-create-account/group/{id}', [ServiceManagerUseraccountController::class, 'createAccount'])->name('user-create-account.group');
                Route::get('/user-create-account/chcckState/{id}', [ServiceManagerUseraccountController::class, 'chcckState'])->name('user-create-account.chcckState');
                Route::get('/create-account/group-account-list/{id}', [ServiceManagerUseraccountController::class, 'getGroupAccountList'])->name('create-account.group-account-list');
                Route::get('/create-account/customer-list', [ServiceManagerUseraccountController::class, 'getCustomerAccountList'])->name('create-account.customer-list');
                Route::get('/create-account/supplier-list', [ServiceManagerUseraccountController::class, 'getSupplierAccountList'])->name('create-account.supplier-list');
                Route::get('/create-account/sales-list', [ServiceManagerUseraccountController::class, 'getSalesAccountList'])->name('create-account.sales-list');

                // labour-code
                Route::get('/labour-code', [ServiceManagerLabourCodeController::class, 'index'])->name('labour-code.index');
                Route::get('/labour-code/data', [ServiceManagerLabourCodeController::class, 'getData'])->name('labour-code.data');
                Route::post('/labour-code/store', [ServiceManagerLabourCodeController::class, 'store'])->name('labour-code.store');
                Route::get('/labour-code/edit/{id}', [ServiceManagerLabourCodeController::class, 'edit'])->name('labour-code.edit');
                Route::post('/labour-code/update/{id}', [ServiceManagerLabourCodeController::class, 'update'])->name('labour-code.update');
                Route::delete('/labour-code/delete/{id}', [ServiceManagerLabourCodeController::class, 'destroy'])->name('labour-code.delete');
                Route::get('/labour-code/get', [ServiceManagerLabourCodeController::class, 'labourCodeGet'])->name('labour-code-get');

                // parts
                Route::get('/parts', [ServiceManagerPartsCodeController::class, 'index'])->name('parts.index');
                Route::get('/parts/data', [ServiceManagerPartsCodeController::class, 'getData'])->name('parts.data');
                Route::post('/parts/store', [ServiceManagerPartsCodeController::class, 'store'])->name('parts.store');
                Route::get('/parts/edit/{id}', [ServiceManagerPartsCodeController::class, 'edit'])->name('parts.edit');
                Route::post('/parts/update/{id}', [ServiceManagerPartsCodeController::class, 'update'])->name('parts.update');
                Route::delete('/parts/delete/{id}', [ServiceManagerPartsCodeController::class, 'destroy'])->name('parts.delete');
                Route::get('/parts/get', [ServiceManagerPartsCodeController::class, 'partsGet'])->name('parts-get');

                // customer-voice
                Route::get('/customer-voice', [ServiceManagerCustomerVoiceController::class, 'index'])->name('customer-voice.index');
                Route::get('/customer-voice/data', [ServiceManagerCustomerVoiceController::class, 'getData'])->name('customer-voice.data');
                Route::post('/customer-voice/store', [ServiceManagerCustomerVoiceController::class, 'store'])->name('customer-voice.store');
                Route::get('/customer-voice/edit/{id}', [ServiceManagerCustomerVoiceController::class, 'edit'])->name('customer-voice.edit');
                Route::post('/customer-voice/update/{id}', [ServiceManagerCustomerVoiceController::class, 'update'])->name('customer-voice.update');
                Route::delete('/customer-voice/delete/{id}', [ServiceManagerCustomerVoiceController::class, 'destroy'])->name('customer-voice.delete');

                // complaint
                Route::get('/complaint', [ServiceManagerComplaintController::class, 'index'])->name('complaint.index');
                Route::get('/complaint/data', [ServiceManagerComplaintController::class, 'getData'])->name('complaint.data');
                Route::post('/complaint/store', [ServiceManagerComplaintController::class, 'store'])->name('complaint.store');
                Route::get('/complaint/edit/{id}', [ServiceManagerComplaintController::class, 'edit'])->name('complaint.edit');
                Route::post('/complaint/update/{id}', [ServiceManagerComplaintController::class, 'update'])->name('complaint.update');
                Route::delete('/complaint/delete/{id}', [ServiceManagerComplaintController::class, 'destroy'])->name('complaint.delete');

                // solution
                Route::get('/solution', [ServiceManagerSolutionController::class, 'index'])->name('solution.index');
                Route::get('/solution/data', [ServiceManagerSolutionController::class, 'getData'])->name('solution.data');
                Route::post('/solution/store', [ServiceManagerSolutionController::class, 'store'])->name('solution.store');
                Route::get('/solution/edit/{id}', [ServiceManagerSolutionController::class, 'edit'])->name('solution.edit');
                Route::post('/solution/update/{id}', [ServiceManagerSolutionController::class, 'update'])->name('solution.update');
                Route::delete('/solution/delete/{id}', [ServiceManagerSolutionController::class, 'destroy'])->name('solution.delete');
                Route::get('/solution/list', [ServiceManagerSolutionController::class, 'solutionList'])->name('solution.list');

                // gate pass
                Route::get('/gate-pass', [ServiceManagerGatepassController::class, 'index'])->name('gate-pass');
                Route::get('/gate-pass/data', [ServiceManagerGatepassController::class, 'getData'])->name('gate-pass.data');
                Route::get('/gate-pass-entry', [ServiceManagerGatepassController::class, 'add'])->name('gate-pass-entry');
                Route::post('/gate-pass/store', [ServiceManagerGatepassController::class, 'store'])->name('gate-pass.store');
                Route::post('/gate-pass/upload-image', [ServiceManagerGatepassController::class, 'uploadImage'])->name('gate-pass.upload-image');
                Route::get('/gate-pass/download-image',  [ServiceManagerGatepassController::class, 'downloadImage'])->name('gate-pass.download-image');
                Route::get('/gate-pass/{id}', [ServiceManagerGatepassController::class, 'show'])->name('gate-pass.show');
                Route::get('/gate-pass/edit/{id}',    [ServiceManagerGatepassController::class, 'edit'])->name('gate-pass.edit');
                Route::post('/gate-pass/update/{id}', [ServiceManagerGatepassController::class, 'update'])->name('gate-pass.update');

                // gate pass Out
                Route::get('/gate-pass-out', [ServiceManagerGatepassController::class, 'gatePassOut'])->name('gate-pass-out');
                Route::get('/gate-pass-out/data', [ServiceManagerGatepassController::class, 'getOutData'])->name('gate-pass-out.data');
                Route::get('/gate-pass-out/voices', [ServiceManagerGatepassController::class, 'outVoices'])->name('gate-pass-out.voices');
                Route::get('/gate-pass-out-entry', [ServiceManagerGatepassController::class, 'outAdd'])->name('gate-pass-out-entry');
                Route::post('/gate-pass-out/store', [ServiceManagerGatepassController::class, 'outStore'])->name('gate-pass-out.store');

                Route::get('/gate-pass-approval',               [ServiceManagerGatepassController::class, 'approvalIndex'])->name('gate-pass-approval');
                Route::get('/gate-pass-approval/data',          [ServiceManagerGatepassController::class, 'approvalData'])->name('gate-pass-approval.data');
                Route::post('/gate-pass-approval/update-status', [ServiceManagerGatepassController::class, 'updateApprovalStatus'])->name('gate-pass-approval.update-status');

                // appointment
                Route::get('/appointment', [ServiceManagerAppointmentController::class, 'index'])->name('appointment');
                Route::get('/appointment/data', [ServiceManagerAppointmentController::class, 'getData'])->name('appointment.data');
                Route::get('/appointment-entry', [ServiceManagerAppointmentController::class, 'add'])->name('appointment-entry');
                Route::post('/appointment/store', [ServiceManagerAppointmentController::class, 'store'])->name('appointment.store');
                Route::get('/appointment/search-party', [ServiceManagerAppointmentController::class, 'searchParty'])->name('appointment.search');

                // job-card
                Route::get('/job-card', [ServiceManagerJobCardController::class, 'index'])->name('job-card');
                Route::get('/job-card/data', [ServiceManagerJobCardController::class, 'getData'])->name('job-card.data');
                Route::get('/create-job-card', [ServiceManagerJobCardController::class, 'add'])->name('create-job-card');
                Route::get('/job-card/search-party', [ServiceManagerJobCardController::class, 'searchParty'])->name('job-card.search');
                Route::get('/job-card/all-parties', [ServiceManagerJobCardController::class, 'getAllParty'])->name('job-card.all-parties');
                Route::post('/job-card/store', [ServiceManagerJobCardController::class, 'store'])->name('job-card.store');
                Route::get('/job-card/{id}', [ServiceManagerJobCardController::class, 'show'])->name('job-card.show');
                Route::get('/job-card/pdf/{id}', [ServiceManagerJobCardController::class, 'jobCardPDF'])->name('job-card.pdf');
                Route::get('/get-job-card-details{id}', [ServiceManagerJobCardController::class, 'getJobCardDetails'])->name('get-job-card-details');

                // spare part item
                Route::get('/spare-part-item', [ServiceManagerSparepartitemController::class, 'index'])->name('spare-part-item');
                Route::get('/spare-part-item/data', [ServiceManagerSparepartitemController::class, 'getData'])->name('spare-part-item.data');
                Route::post('/spare-part-item/store', [ServiceManagerSparepartitemController::class, 'store'])->name('spare-part-item.store');
                Route::get('/spare-part-item/edit/{id}', [ServiceManagerSparepartitemController::class, 'edit'])->name('spare-part-item.edit');
                Route::post('/spare-part-item/update/{id}', [ServiceManagerSparepartitemController::class, 'update'])->name('spare-part-item.update');
                Route::delete('/spare-part-item/delete/{id}', [ServiceManagerSparepartitemController::class, 'destroy'])->name('spare-part-item.delete');
                Route::get('/spare-part-item/list', [ServiceManagerSparepartitemController::class, 'accessoriesItemList'])->name('spare-part-item.list');
                Route::get('/spare-part-item/get-items', [ServiceManagerSparepartitemController::class, 'getItems'])->name('spare-part-item-get');
                Route::get('spare-part-item/get-by-barcode/{barcode}', [ServiceManagerSparepartitemController::class, 'getItemByBarcode'])->name('spare-part-item.get-by-barcode');

                // ---- Barcode routes ----
                Route::get('/spare-part-item/generate-barcode', [ServiceManagerSparepartitemController::class, 'getNextBarcode'])->name('spare-part-item.generate-barcode');
                Route::post('/spare-part-item/set-barcode/{id}', [ServiceManagerSparepartitemController::class, 'setBarcode'])->name('spare-part-item.set-barcode');
                Route::post('/spare-part-item/auto-generate-barcode/{id}', [ServiceManagerSparepartitemController::class, 'autoGenerateBarcode'])->name('spare-part-item.auto-generate-barcode');
                Route::post('/spare-part-item/bulk-generate-barcode', [ServiceManagerSparepartitemController::class, 'bulkAutoGenerateBarcode'])->name('spare-part-item.bulk-generate-barcode');
                Route::get('/spare-part-item/barcode/{barcode}', [ServiceManagerSparepartitemController::class, 'getItemByBarcode'])->name('spare-part-item.get-by-barcode');
                Route::get('/spare-part-item/barcode-manager', [ServiceManagerSparepartitemController::class, 'barcodeManagerIndex'])->name('spare-part-item.barcode-manager');
                Route::get('/spare-part-item/barcode-manager/data', [ServiceManagerSparepartitemController::class, 'barcodeManagerData'])->name('spare-part-item.barcode-manager-data');

                // spare-part purchase order
                Route::get('/spare-part-purchase-order', [ServiceManagerSparepartPurchaseOrderController::class, 'index'])->name('spare-part-purchase-order');
                Route::get('/spare-part-purchase-order/data', [ServiceManagerSparepartPurchaseOrderController::class, 'getData'])->name('spare-part-purchase-order.data');
                Route::get('/spare-part-purchase-order-add', [ServiceManagerSparepartPurchaseOrderController::class, 'add'])->name('spare-part-purchase-order-add');
                Route::post('/spare-part-purchase-order/store', [ServiceManagerSparepartPurchaseOrderController::class, 'store'])->name('spare-part-purchase-order.store');
                Route::get('/spare-part-purchase-order-edit/{id}', [ServiceManagerSparepartPurchaseOrderController::class, 'edit'])->name('spare-part-purchase-order-edit');
                Route::post('/spare-part-purchase-order/update', [ServiceManagerSparepartPurchaseOrderController::class, 'update'])->name('spare-part-purchase-order.update');
                Route::get('/spare-part-purchase-order/get-data', [ServiceManagerSparepartPurchaseOrderController::class, 'orderData'])->name('spare-part-purchase-order.get-data');
                Route::get('/spare-part-purchase-order/details/{encryptedId}', [ServiceManagerSparepartPurchaseOrderController::class, 'details'])->name('spare-part-purchase-order.details');

                // spare-part purchase
                Route::get('/purchase-spare-part-register', [ServiceManagerSparepartpurchaseController::class, 'index'])->name('purchase-spare-part-register');
                Route::get('/spare-part-purchase-entry', [ServiceManagerSparepartpurchaseController::class, 'add'])->name('spare-part-purchase-entry');
                Route::post('/spare-part-purchase-entry/store', [ServiceManagerSparepartpurchaseController::class, 'store'])->name('spare-part-purchase-entry.store');
                Route::get('/purchase-spare-part-register/data', [ServiceManagerSparepartpurchaseController::class, 'getData'])->name('purchase-spare-part-register.data');
                Route::get('/spare-part-purchase-item/{id}', [ServiceManagerSparepartpurchaseController::class, 'purchaseItemView'])->name('spare-part-purchase-item.view');
                Route::post('/spare-part-purchase/transport/update', [ServiceManagerSparepartpurchaseController::class, 'updateTransportDetails'])->name('spare-part-purchase.transport.update');
                Route::post('/spare-part-purchase-item/update/{id}', [ServiceManagerSparepartpurchaseController::class, 'purchaseDetailsUpdate'])->name('spare-part-purchase-item.update');
                Route::post('/spare-part-purchase/gst-portal-update', [ServiceManagerSparepartpurchaseController::class, 'updateGstPortalSubmission'])->name('spare-part-purchase.gst-portal-update');
                Route::get('/spare-part-item/check-code/{id}/{code}', [ServiceManagerSparepartpurchaseController::class, 'checkCode']);

                Route::get('/spare-part-purchase-edit/{id}', [ServiceManagerSparepartpurchaseController::class, 'edit'])->name('spare-part-purchase.edit');
                Route::post('/spare-part-purchase-update', [ServiceManagerSparepartpurchaseController::class, 'update'])->name('spare-part-purchase.update');

                Route::get('/spare-part-stock-report', [ServiceManagerSparepartpurchaseController::class, 'sparePartStockReport'])->name('spare-part-stock-report');
                Route::get('/spare-part-stock-report/data', [ServiceManagerSparepartpurchaseController::class, 'sparePartStockReportData'])->name('spare-part-stock-report.data');
                Route::get('/spare-part-stock-report-details/data', [ServiceManagerSparepartpurchaseController::class, 'sparePartStockReportDetailsData'])->name('spare-part-stock-report-details.data');
                Route::get('/spare-part-stock-report-details/{id}', [ServiceManagerSparepartpurchaseController::class, 'sparePartItemDetails'])->name('spare-part-stock-report-details');
                Route::get('/spare-part-stock-report/variants/{id}', [ServiceManagerSparepartpurchaseController::class, 'sparePartItemVariants'])->name('spare-part-stock-report.variants');

                // spare-part sales
                Route::get('/spare-part/sales-register', [ServiceManagerSparepartsalesController::class, 'index'])->name('spare-part.sales-register');
                Route::get('/spare-part/sales-register/data', [ServiceManagerSparepartsalesController::class, 'getData'])->name('spare-part.sales-register.data');
                Route::get('/spare-part/sales-entry', [ServiceManagerSparepartsalesController::class, 'add'])->name('spare-part.sales-entry');
                Route::post('/spare-part/sales-entry/store', [ServiceManagerSparepartsalesController::class, 'store'])->name('spare-part.sales-entry.store');
                Route::get('spare-part/sales-entry/view/{encryptedId}', [ServiceManagerSparepartsalesController::class, 'view'])->name('spare-part.sales-entry.view');
                Route::get('/spare-part/sales-register/print/{encryptedId}', [ServiceManagerSparepartsalesController::class, 'print'])->name('spare-part.sales-register.print');
            });

        Route::middleware('employee.role:advisor')
            ->prefix('employee/advisor')
            ->name('employee.advisor.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [AdvisorDashboard::class, 'index'])->name('dashboard');

                // gate pass
                Route::get('/gate-pass', [AdvisorGatepassController::class, 'index'])->name('gate-pass');
                Route::get('/gate-pass/data', [AdvisorGatepassController::class, 'getData'])->name('gate-pass.data');
                Route::get('/gate-pass-entry', [AdvisorGatepassController::class, 'add'])->name('gate-pass-entry');
                Route::post('/gate-pass/store', [AdvisorGatepassController::class, 'store'])->name('gate-pass.store');
                Route::post('/gate-pass/upload-image', [AdvisorGatepassController::class, 'uploadImage'])->name('gate-pass.upload-image');
                Route::get('/gate-pass/download-image',  [AdvisorGatepassController::class, 'downloadImage'])->name('gate-pass.download-image');
                Route::get('/gate-pass/{id}', [AdvisorGatepassController::class, 'show'])->name('gate-pass.show');
                Route::get('/gate-pass/edit/{id}',    [AdvisorGatepassController::class, 'edit'])->name('gate-pass.edit');
                Route::post('/gate-pass/update/{id}', [AdvisorGatepassController::class, 'update'])->name('gate-pass.update');

                // gate pass Out
                Route::get('/gate-pass-out', [AdvisorGatepassController::class, 'gatePassOut'])->name('gate-pass-out');
                Route::get('/gate-pass-out/data', [AdvisorGatepassController::class, 'getOutData'])->name('gate-pass-out.data');
                Route::get('/gate-pass-out/voices', [AdvisorGatepassController::class, 'outVoices'])->name('gate-pass-out.voices');
                Route::get('/gate-pass-out-entry', [AdvisorGatepassController::class, 'outAdd'])->name('gate-pass-out-entry');
                Route::post('/gate-pass-out/store', [AdvisorGatepassController::class, 'outStore'])->name('gate-pass-out.store');
            });

        Route::middleware('employee.role:mechanical')
            ->prefix('employee/mechanical')
            ->name('employee.mechanical.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [MechanicalDashboard::class, 'index'])->name('dashboard');

                // gate pass
                Route::get('/gate-pass', [MechanicalGatepassController::class, 'index'])->name('gate-pass');
                Route::get('/gate-pass/data', [MechanicalGatepassController::class, 'getData'])->name('gate-pass.data');
                Route::get('/gate-pass-entry', [MechanicalGatepassController::class, 'add'])->name('gate-pass-entry');
                Route::post('/gate-pass/store', [MechanicalGatepassController::class, 'store'])->name('gate-pass.store');
                Route::post('/gate-pass/upload-image', [MechanicalGatepassController::class, 'uploadImage'])->name('gate-pass.upload-image');
                Route::get('/gate-pass/download-image',  [MechanicalGatepassController::class, 'downloadImage'])->name('gate-pass.download-image');
                Route::get('/gate-pass/{id}', [MechanicalGatepassController::class, 'show'])->name('gate-pass.show');
                Route::get('/gate-pass/edit/{id}',    [MechanicalGatepassController::class, 'edit'])->name('gate-pass.edit');
                Route::post('/gate-pass/update/{id}', [MechanicalGatepassController::class, 'update'])->name('gate-pass.update');

                // gate pass Out
                Route::get('/gate-pass-out', [MechanicalGatepassController::class, 'gatePassOut'])->name('gate-pass-out');
                Route::get('/gate-pass-out/data', [MechanicalGatepassController::class, 'getOutData'])->name('gate-pass-out.data');
                Route::get('/gate-pass-out/voices', [MechanicalGatepassController::class, 'outVoices'])->name('gate-pass-out.voices');
                Route::get('/gate-pass-out-entry', [MechanicalGatepassController::class, 'outAdd'])->name('gate-pass-out-entry');
                Route::post('/gate-pass-out/store', [MechanicalGatepassController::class, 'outStore'])->name('gate-pass-out.store');
            });

        Route::middleware('employee.role:store_manager')
            ->prefix('employee/store-manager')
            ->name('employee.storemanager.')
            ->group(function () {

                // dashboard
                Route::get('/dashboard', [StoreManagerDashboard::class, 'index'])->name('dashboard');

                // job card part request
                Route::controller(StoreManagerJobCardPartRequestController::class)
                    ->prefix('job-card-part-request')
                    ->group(function () {
                        Route::get('/', 'index')->name('job-card-part-request');
                        Route::get('/data', 'getData')->name('job-card-part-request.data');
                        Route::get('/create', 'create')->name('job-card-part-request.create');
                        Route::get('/issues', 'issues')->name('job-card-part-request.issues');
                        Route::get('/items', 'items')->name('job-card-part-request.items');
                        Route::post('/store', 'store')->name('job-card-part-request.store');
                        Route::get('/details/{enc}', 'details')->name('job-card-part-request.details');
                        Route::get('/export-excel', 'exportExcel')->name('job-card-part-request.export.excel');
                        Route::get('/export-pdf', 'exportPdf')->name('job-card-part-request.export.pdf');
                    });

                Route::get('/accessories-request', [StoreManagerPartRequestController::class, 'accessoriesAllot'])->name('accessories-request');
                Route::get('/accessories-request/data', [StoreManagerPartRequestController::class, 'accessoriesAllotData'])->name('accessories-request.data');
            });

        Route::middleware('employee.role:hr')
            ->prefix('employee/hr')
            ->name('employee.hr.')
            ->group(function () {

                // DASHBOARD
                Route::get('/dashboard', [HrDashboard::class, 'index'])->name('dashboard');
                Route::get('/employee-day-wise-master', \App\Http\Controllers\Employee\Hr\DayWiseController::class)->name('day-wise');
                Route::get('/leave-balance-report', LeaveBalanceReportController::class)->name('leave-balance.index');

                Route::prefix('policy-document')->name('policy.')->controller(PolicyController::class)->group(function () {
                    Route::get('/categories', 'categoryIndex')->name('categories');
                    Route::get('/categories/data', 'categoryData')->name('categories.data');
                    Route::post('/categories', 'saveCategory')->name('categories.save');
                    Route::get('/create', 'create')->name('create');
                    Route::get('/data', 'data')->name('data');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{id}/view', 'preview')->whereNumber('id')->name('view');
                    Route::get('/{id}/download', 'download')->whereNumber('id')->name('download');
                });

                // Interview Routes
                Route::get('/employee-interview', [EmployeeInterviewController::class, 'index'])->name('interview.index');
                Route::get('/employee-interview/data', [EmployeeInterviewController::class, 'getData'])->name('interview.data');
                Route::post('/employee-interview/store', [EmployeeInterviewController::class, 'store'])->name('interview.store');

                // Edit & Update Routes
                Route::get('/employee-interview/edit/{encryptedId}', [EmployeeInterviewController::class, 'edit'])->name('interview.edit');
                Route::post('/employee-interview/update/{encryptedId}', [EmployeeInterviewController::class, 'update'])->name('interview.update');

                // Employee Register Routes
                Route::get('/employee-register', [EmployeeRegisterController::class, 'index'])->name('register.index');
                Route::post('/employee-register/store', [EmployeeRegisterController::class, 'store'])->name('register.store');
                Route::get('/employee-register/generate-id', [EmployeeRegisterController::class, 'generateId'])->name('register.generate-id');
                Route::get('/employee-register/list', [EmployeeRegisterController::class, 'indexList'])->name('register.list');
                Route::get('/employee-register/list-data', [EmployeeRegisterController::class, 'getData'])->name('register.data');
                Route::get('/employee-register/view/{id}', [EmployeeRegisterController::class, 'view'])->name('register.view');
                Route::get('/employee-register/edit/{id}', [EmployeeRegisterController::class, 'edit'])->name('register.edit');

                // Attendance Day
                Route::get('/attendance-day', [AttendanceController::class, 'dayIndex'])->name('attendance.day.index');
                Route::get('/attendance-day/data', [AttendanceController::class, 'dayData'])->name('attendance.day.data');

                // Attendance Register
                Route::get('/attendance-register', [AttendanceController::class, 'registerIndex'])->name('attendance.register.index');
                Route::get('/attendance-register/data', [AttendanceController::class, 'registerData'])->name('attendance.register.data');

                // Attendance Add / Edit
                Route::get('/attendance-add', [AttendanceController::class, 'addForm'])->name('attendance.add');
                Route::post('/attendance-store', [AttendanceController::class, 'store'])->name('attendance.store');

                Route::get('/attendance-bulk', [AttendanceController::class, 'bulkList'])->name('attendance.bulk.list');
                Route::post('/attendance-bulk', [AttendanceController::class, 'bulkSave'])->name('attendance.bulk.save');

                // Employee Monthly Overview
                Route::get('/employee-monthly-overview', [EmployeeMonthlyOverviewController::class, 'index'])->name('monthly-overview.index');
                Route::get('/employee-monthly-overview/data', [EmployeeMonthlyOverviewController::class, 'data'])->name('monthly-overview.data');
                // Route::get('/employee-monthly-overview/export', [EmployeeMonthlyOverviewController::class, 'exportExcel'])->name('monthly-overview.export');

                // Payroll
                Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
                Route::get('/payroll/export', [PayrollController::class, 'exportExcel'])->name('payroll.export');

                Route::get('overtime-penalty-report', [OvertimePenaltyReportController::class, 'index'])->name('overtime.penalty.index');

                // Attendance Setting
                Route::controller(AttendanceSettingController::class)
                    ->prefix('attendance-setting')
                    ->name('attendance-setting.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/data', 'data')->name('data');
                        Route::post('/store', 'store')->name('store');
                        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
                    });

                Route::controller(\App\Http\Controllers\Employee\Hr\DocumentController::class)
                    ->name('documents.')->group(function () {
                        Route::prefix('document-center/categories')->name('categories')->group(function () {
                            Route::view('/', 'employee.hr.category_manager', ['module' => 'documents', 'categoryLabel' => 'Document Category'])->name('');
                            Route::get('data', [\App\Http\Controllers\Employee\Hr\DocumentCategoryController::class, 'listing'])->name('.data');
                            Route::post('/', [\App\Http\Controllers\Employee\Hr\DocumentCategoryController::class, 'save'])->name('.save');
                        });
                        Route::get('document-center/create', 'editor')->name('index.create');
                        Route::get('salary-slip-maker/create', 'editor')->name('salary.create');
                        Route::get('document-center', 'index')->name('index');
                        Route::get('salary-slip-maker', 'index')->name('salary');
                        Route::get('document-center/data', 'listing')->name('data');
                        Route::get('document-center/profile/{employee}', 'profile')->whereNumber('employee')->name('profile');
                        Route::get('document-center/{id}', 'read')->whereNumber('id')->name('read');
                        Route::post('document-center/{id?}', 'save')->whereNumber('id')->name('save');
                        Route::delete('document-center/{id}', 'destroy')->whereNumber('id')->name('delete');
                    });

                // Announcements
                Route::controller(AnnouncementController::class)
                    ->prefix('announcements')
                    ->name('announcements.')
                    ->group(function () {
                        Route::get('/category', 'category')->name('category');
                        Route::get('/', 'announcements')->name('index');
                        Route::get('/category/data', 'categoryData')->name('category.data');
                        Route::post('/category/{id?}', 'saveCategory')->whereNumber('id')->name('category.save');
                        Route::delete('/category/{id}', 'deleteCategory')->whereNumber('id')->name('category.delete');
                        Route::get('/data', 'data')->name('data');
                        Route::get('/media/{id}', 'media')->whereNumber('id')->name('media');
                        Route::post('/{id?}', 'save')->whereNumber('id')->name('save');
                        Route::delete('/{id}', 'delete')->whereNumber('id')->name('delete');
                    });

                Route::controller(LeaveApprovalController::class)->prefix('leave')->name('leave.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('data', 'data')->name('data');
                    Route::post('{id}/action', 'action')->whereNumber('id')->name('action');
                    Route::get('{id}/attachment', 'attachment')->whereNumber('id')->name('attachment');
                });

                Route::controller(LeaveTypeController::class)->prefix('leave-type')->name('leavetype.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('data', 'data')->name('data');
                    Route::post('/', 'store')->name('store');
                    Route::post('defaults', 'defaults')->name('defaults');
                    Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
                });

                // Help Desk
                Route::controller(HelpDeskController::class)
                    ->prefix('help-desk')
                    ->name('helpdesk.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('type-master', 'typeIndex')->name('type.index');
                        Route::get('data', 'data')->name('data');
                        Route::post('{id}/action', 'action')->whereNumber('id')->name('action');

                        // Ticket Type Management
                        Route::get('types', 'types')->name('types');
                        Route::post('types', 'storeType')->name('types.store');
                        Route::delete('types/{id}', 'destroyType')->whereNumber('id')->name('types.destroy');
                    });

                // Expense Master
                Route::controller(ExpenseCategoryController::class)
                    ->prefix('expense-master')
                    ->name('expense.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('data', 'data')->name('data');
                        Route::post('/', 'store')->name('store');
                        Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
                    });

                // Expense Register
                Route::controller(ExpenseRegisterController::class)
                    ->prefix('expense-register')
                    ->name('expense-register.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('data', 'data')->name('data');
                        Route::post('{id}/action', 'action')
                            ->whereNumber('id')
                            ->name('action');
                        Route::get('{id}/proof', 'proof')
                            ->whereNumber('id')
                            ->name('proof');                         
                    });
            });
    });
});
