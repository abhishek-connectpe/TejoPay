<?php

use App\Helpers\CommonHelper;
use App\Http\Controllers\Admin\ActiveUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserServiceController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BulkPayoutController;
use App\Http\Controllers\AEPSController;
use App\Http\Controllers\RechargeController;
use App\Http\Controllers\UpiController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Admin\AdminController;
// use App\Http\Controllers\Employee\EmployeeController;
// use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\Admin\AutoCollectApisController;
use App\Http\Controllers\Admin\AutoSettlementController as AdminAutoSettlementController;
use App\Http\Controllers\Clients\Api\v1\OrderController as OrderClientsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DynamicBillingController;
use App\Http\Controllers\Admin\GlobalBillingController;
use App\Http\Controllers\Admin\DisputedTxnController;
use App\Http\Controllers\Admin\PartnersVanController;
use App\Http\Controllers\Admin\SmartCollectController;
use App\Http\Controllers\Admin\UserBankListController;
use App\Http\Controllers\Admin\AdminCommonController;
use App\Http\Controllers\Admin\ManualSettlementController;
use App\Http\Controllers\Admin\TransferDataController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Api\v1\CallbackController;
use App\Http\Controllers\Api\v1\Callbacks\AEPSCallbackController;
use App\Http\Controllers\Api\v1\Callbacks\FundCallbackController;
use App\Http\Controllers\Api\v1\Callbacks\RazorPayCallbackController;
use App\Http\Controllers\Api\v1\Callbacks\IblCallbackController;
use App\Http\Controllers\Api\v1\EasebuzzVanController;
use App\Http\Controllers\Api\v1\PayoutCallbackController;
use App\Http\Controllers\Api\v1\RazPayVanController;
use App\Http\Controllers\AutoCollectController;
use App\Http\Controllers\BulkUpiCreditCtrl;
use App\Http\Controllers\InstantpayController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VerifyEmailController;
use App\Http\Controllers\SystemEmailController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Admin\ReconcileController;
use App\Http\Controllers\Api\v1\BulkPayoutController as V1BulkPayoutController;
use App\Http\Controllers\Api\v1\FilterPayoutController;
use App\Http\Controllers\Api\v1\UserController;
use App\Http\Controllers\AutoSettlementController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\Admin\TestCommonController;
use App\Http\Controllers\Admin\RechargeController as AdminRechargeController;
use App\Http\Controllers\Admin\AdminOCRController;
use App\Http\Controllers\Admin\AdminDMTController;
use App\Http\Controllers\Admin\AdminPANController;
use App\Http\Controllers\Admin\AdminInsuranceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\v1\Callbacks\BankopenCallbackController;
use App\Http\Controllers\Api\v1\Callbacks\RechargeCallbackController;
use App\Http\Controllers\Api\v1\OBVanController;
use App\Http\Controllers\UserReportController;
use App\Http\Controllers\ValidationSuiteController;
use App\Http\Controllers\VirtualAccountTpvController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Api\v1\Callbacks\PANCallbackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SendEmailOtpJob;
use App\Mail\SendEmailOtp;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\SwitchPayinController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::domain(env('APP_API_DOMAIN'))->group(function() {
    if (env('APP_ENV') == 'production') {
        Route::get('/', function() {
            return redirect()->away(env('APP_USERAPP_URL'));
        });
    }
});*/


// employee dashboard route start here 



Route::group(['middleware' => ['auth', 'IsEmployee']], function () {
    Route::get('employee/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
    Route::prefix('employee')->group(function () {
        Route::get('load-money-request', [EmployeeController::class, 'loadMoneyList']);
        Route::post('load-money-request/{action}', [EmployeeController::class, 'loadMoneyListUpdate']);
        Route::post('ajax/load-money-request', [EmployeeController::class, 'loadMoneyRequest']);


        Route::get('orders', [EmployeeController::class, 'ordersList']);
        Route::get('bulk', [AdminController::class, 'bulkPayoutList']);
        Route::get('switching', [AdminController::class, 'switching']);
        Route::post('switch/update', [AdminController::class, 'switchUpdate']);
        
        Route::get('contacts', [AdminController::class, 'contactList']);
        Route::get('api-logs', [EmployeeController::class, 'viewApiLogs']);
        Route::post('api-logs', [EmployeeController::class, 'getApiLogs']);
        Route::get('transactions', [EmployeeController::class, 'allTransaction']);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData']);
        Route::post('test/{type}/{id?}/{returntype?}', [TestCommonController::class, 'fetchData']);


        Route::get('clearQueuedOrder', function () {
            Artisan::call('queued_order:update');
            return 'Queued order failed successfully.';
        })->middleware('throttle:1,4');
        Route::get('updateProcessingOrder', function (Request $request) {
            Artisan::call('processing_order:update');
            return 'Please wait few minutes.';
        })->middleware('throttle:1,5');

        Route::post('/order/statuscheck',[EmployeeController::class,'statusCheck']);
        Route::post('/order/reversed',  [EmployeeController::class, 'orderReversed']);
        Route::post('/order/updateUTR',  [EmployeeController::class, 'updateUTR']);
    });
  
});




// employee dashboard route end here 
Route::group(['middleware' => 'prevent-back-history'],function(){


Route::get('/clear-cache', function () {
    // Clear application cache
    Artisan::call('cache:clear');
    
    // Clear route cache
    Artisan::call('route:clear');
    
    // Clear config cache
    Artisan::call('config:clear');
    
    // Clear view cache
    Artisan::call('view:clear');
    
    return "All caches cleared!";
});

Route::get('/clearall', function () {
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('config:cache');
    return 'DONE';
});

Auth::routes(['verify' => true]);

Route::get('/', function () {
    return redirect('login');
});
Route::get('login1',function(){
    return view('auth/login1');
});
Route::get('/home', function () {
    return redirect('user/dashboard');
});

Route::post('sendOtp', [LoginController::class, 'send_mobile_otp']);
Route::post('verifyotp',    [LoginController::class, 'verifyotpmobile']);
Route::post('resendotp/{id}',    [LoginController::class, 'resendotp']);
Route::post('signUp', [RegisterController::class, 'signUp']);



Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');


Route::get('email/verification-notification/{email}', [VerifyEmailController::class, 'resendEmail'])->middleware(['throttle:6,1'])->name('verification.send');
Route::get('getbusiness_sub_category/{id}', [UsersController::class, 'getBusinessSubCategory']);
Route::get('getbusiness_sub_category_by_user_id/{id}/{userId}', [UsersController::class, 'getBusinessSubCategoryByUserId']);

Route::group(['middleware' => ['auth', 'IsUser']], function () {
    Route::prefix('user')->group(function () {
        Route::post('/payoutfordirect', [OrderClientsController::class, 'payout']);        
        Route::get('/filterutr/{id}', [HomeController::class, 'filterutr']);
        Route::get('dashboard', [HomeController::class, 'index']);
        Route::get('/sendOrderDataTotEmail', [HomeController::class, 'sendOrderDataTotEmail']);
        Route::get('profile', [UsersController::class, 'myProfile']);
        Route::post('store', [UsersController::class, 'manualSettlementStore'])->name('manual.settlements.done');
        Route::get('createVan/{id}', [UsersController::class, 'createVan']);
        Route::get('profile/{slug}', [UsersController::class, 'profileUpdate']);
        Route::get('apikeys', [UsersController::class, 'apikeys'])->name('apikeys.index');
        Route::get('iplist', [UsersController::class, 'iplist'])->name('iplist.index');
        Route::get('profile/{slug}', [UsersController::class, 'profileUpdate']);
        Route::get('myservices', [UserServiceController::class, 'index'])->name('myservices.index');
        Route::get('trans/fundTransfer', [UsersController::class, 'fundTransfer']);
        Route::get('getWebhook', [UsersController::class, 'getWebhook'])->name('getWebhook.index');
        Route::get('transaction/list', [UsersController::class, 'transactionList']);
        Route::get('transactions', [UsersController::class, 'mytransactions']);
        Route::get('/market', [MarketController::class, 'index'])->name('market.index');
        Route::post('/user-api-requests', [MarketController::class, 'storeUserApiRequest'])->name('storeUserApiRequest');
        Route::get('van-callbacks', [UsersController::class, 'vanCallbacks']);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData']);
        Route::get('allreports/excelDownloadLink/{id}', [UserReportController::class, 'excelDownloadLink']);
        Route::post('allreports/ajaxGenerateExcelFile', [UserReportController::class, 'ajaxGenerateExcelFile']);
        Route::get('allreports/getCountRecord', [UserReportController::class, 'getCountRecord']);
        Route::get('allreports/excel/download', [UserReportController::class, 'excelDownload']);
        Route::post('allreports/{service}', [UserReportController::class, 'transactionReport']);
        Route::post('removeExportFile/{id}', [UserReportController::class, 'removeExportFile']);
        
        Route::get('vpa-transaction', [UsersController::class, 'vpaTransaction']);
        Route::get('load-money-request', [UsersController::class, 'loadMoney']);
        Route::get('paying-money-request', [UsersController::class, 'payinList'])->name('payinList');
        Route::post('ajax/load-money-request', [UsersController::class, 'loadMoneyRequest']);

        Route::get('auto-settlements', [AutoSettlementController::class, 'index']);

        Route::prefix('accounts')->group(function () {
            Route::post('add-ip', [UserController::class, 'addIp']);
            Route::post('ip-delete/{id}', [UserController::class, 'ipDelete'])->whereNumber('id');
            Route::post('profile-change-password', [UserController::class, 'profileChangePassword']);
            Route::post('profile-update', [UserController::class, 'updateProfile']);
            Route::post('update-bank-details', [UserController::class, 'updateBankDetails']);
            Route::post('api-key-generate', [UserController::class, 'apikeyGenerate']);
            Route::post('sdk-api-key', [UserController::class, 'sdkApiKey']);
            Route::post('matm-sdk-api-key', [UserController::class, 'matmSdkApiKey']);
            Route::post('webhook-update', [UserController::class, 'webhookUpdate']);
            Route::post('payin-webhook-update', [UserController::class, 'payinWebhookUpdate']);
            Route::post('service-activate', [UserController::class, 'serviceActivate']);
            Route::post('business-profile-update', [UserController::class, 'businessProfileUpdate']);
            Route::post('transfer-amount', [UserController::class, 'transferAmount'])->middleware('throttle:1,1');
        });
        Route::prefix('payout')->group(function () {
        Route::get('/', [PayoutController::class, 'index'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
      
        Route::get('bulk', [BulkPayoutController::class, 'index'])->name('bulk.index')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::get('bulkExport/{batch_id}', [BulkPayoutController::class, 'exportBulkPayout'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::get('bulkPayout/approveOtp/{id}', [BulkPayoutController::class, 'bulkPayoutApproveOtp'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
      
        // Route::post('order-history-chart', [FilterPayoutController::class, 'orderHistoryChart'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
    });
    
    });
    
    
    

    Route::prefix('payout')->group(function () {
        // Route::get('/', [PayoutController::class, 'index'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        // Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        // Route::get('orders', [OrderController::class, 'index'])->name('orders.index')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('/order/cancelled',  [OrderController::class, 'orderCancel']);
        Route::post('contacts', [ContactController::class, 'store'])->name('contacts.store')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('orders', [OrderController::class, 'store'])->name('orders.store')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        // Route::get('bulk', [BulkPayoutController::class, 'index'])->name('bulk.index')->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        // Route::get('bulkExport/{batch_id}', [BulkPayoutController::class, 'exportBulkPayout'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        // Route::get('bulkPayout/approveOtp/{id}', [BulkPayoutController::class, 'bulkPayoutApproveOtp'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('verifyotpforbulkpayout', [BulkPayoutController::class, 'verifyOtpForBulkPayout'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('batch/cancelled', [BulkPayoutController::class, 'batchCancel'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('resendOtpOrderApprove/{id}', [BulkPayoutController::class, 'resendOtpOrderApprove'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('inward-outwars', [FilterPayoutController::class, 'inwardOutward'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
        Route::post('import-batch-file', [V1BulkPayoutController::class, 'bulkImport']);
        // Route::post('order-history-chart', [FilterPayoutController::class, 'orderHistoryChart'])->middleware('is_service_active:' . PAYOUT_SERVICE_ID);
    });

    Route::prefix('upi')->group(function () {
        Route::get('/', [UpiController::class, 'index'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        Route::get('dashboard', [UpiController::class, 'dashboard'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        // Route::get('initiation', [UpiController::class, 'upiInitiation'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        // Route::get('payment-collections', [UpiController::class, 'paymentCollections'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        Route::get('merchants', [UpiController::class, 'merchants'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        Route::get('upicallbacks', [UpiController::class, 'upicallback'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        
        Route::get('upicollects', [UpiController::class, 'upiCollect'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        Route::post('addMerchant', [UpiController::class, 'addMerchant'])->middleware('is_service_active:' . UPI_SERVICE_ID);
        Route::get('dashboard-chart/{type}', [UpiController::class, 'dashboardChart']);
    });


    Route::prefix('va')->group(function () {
        Route::get('/', [VirtualAccountTpvController::class, 'index'])->middleware('is_service_active:' . VA_SERVICE_ID);
        Route::get('clients', [VirtualAccountTpvController::class, 'merchants'])->middleware('is_service_active:' . VA_SERVICE_ID);
        Route::get('payments', [VirtualAccountTpvController::class, 'upicallback'])->middleware('is_service_active:' . VA_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . VA_SERVICE_ID);
    });

    Route::prefix('verification')->group(function () {
        Route::get('/', [ValidationSuiteController::class, 'index'])->middleware('is_service_active:' . VALIDATE_SERVICE_ID);
        Route::get('transactions', [ValidationSuiteController::class, 'upicallback'])->middleware('is_service_active:' . VALIDATE_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . VALIDATE_SERVICE_ID);
    });
    
    


    Route::prefix('collect')->group(function () {
        Route::get('/', [AutoCollectController::class, 'index'])->middleware('is_service_active:' . AUTO_COLLECT_SERVICE_ID);
        Route::get('merchants', [AutoCollectController::class, 'merchants'])->middleware('is_service_active:' . AUTO_COLLECT_SERVICE_ID);
        Route::get('payments', [AutoCollectController::class, 'callbacks'])->middleware('is_service_active:' . AUTO_COLLECT_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . AUTO_COLLECT_SERVICE_ID);
    });


    Route::prefix('aeps')->group(function () {
        Route::get('/', [AEPSController::class, 'index'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
        // Route::get('dashboard', [AEPSController::class, 'dashboard'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
        Route::get('merchants', [AEPSController::class, 'aepsmerchants'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
        Route::get('transactions', [AEPSController::class, 'transaction'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
        Route::get('settlement', [AEPSController::class, 'settlement'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
        Route::post('card-data', [AEPSController::class, 'dashboardCardData'])->middleware('is_service_active:' . AEPS_SERVICE_ID);
    });
    
    Route::prefix('recharge')->group(function () {
        Route::get('/', [RechargeController::class, 'index']);
        // Route::get('/', [RechargeController::class, 'index'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::get('/dorecharge', [RechargeController::class, 'doRecharge']);
        // Route::post('/dorecharge', [RechargeController::class, 'doRecharge'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::post('/getplan', [RechargeController::class, 'getPlan'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID)->name('getplan');
        Route::get('merchants', [RechargeController::class, 'aepsmerchants'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::get('transactions', [RechargeController::class, 'transaction'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::get('settlement', [RechargeController::class, 'settlement'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::post('card-data', [RechargeController::class, 'dashboardCardData'])->middleware('is_service_active:' . RECHARGE_SERVICE_ID);
        Route::get('billerList',[RechargeController::class,'getBillerList']);
        
    });
    
    Route::prefix('complaint')->group(function () {
        Route::get('{type}', [ComplaintController::class, 'index'])->name('complaint');
        Route::get('store', [ComplaintController::class, 'store'])->name('complaintstore');
        
    });
    Route::post('outletonboarding',[InstantpayController::class,'outletOnBoarding'])->name('outletonboarding');
    
    
});
Route::group(['middleware' => ['auth']], function () {
        Route::prefix('admin')->group(function () {
            
            Route::get('employee/onboarding',[EmployeeController::class,'EmployeeOnboarding'])->name('employee.onboarding');
            Route::get('employee/operational',[EmployeeController::class,'EmployeeOperational'])->name('employee.operational');
            
            
            Route::post('employee/onboarding',[EmployeeController::class,'addEmployeeOnboarding'])->name('add.employee.onboarding');
            Route::get('employee/showform',[EmployeeController::class,'showForm'])->name('show.employee.form');
            Route::post('employee/block',[EmployeeController::class,'adminApproval'])->name('employee.block');
            Route::post('employee/update',[EmployeeController::class,'updateEmployee'])->name('employee.update');
            Route::get('employee/permission',[EmployeeController::class,'getEmployeePermission'])->name('employee.permisssion');
            Route::post('employee/savepermission',[EmployeeController::class,'submitPermission'])->name('employee.save.permisssion');
            
            // Route::post('employee/operational',[EmployeeController::class,'addOperationalOnbording'])->name('add.operational.onboarding');
            
        });
        
        
    });
Route::get('exportBulkPayoutByDate/{from}/{to}', [BulkPayoutController::class, 'exportBulkPayoutByDate']);
Route::post('getIndentifiers', [UsersController::class, 'getIndentifiers']);
Route::prefix('admin')->group(function () {
    Route::group(['middleware' => ['auth', 'IsAdmin']], function () {
        // Call Commond
        Route::get('clearQueuedOrder', function () {
            Artisan::call('queued_order:update');
            return 'Queued order failed successfully.';
        })->middleware('throttle:1,4');
        Route::get('updateProcessingOrder', function (Request $request) {
            Artisan::call('processing_order:update');
            return 'Please wait few minutes.';
        })->middleware('throttle:1,5');

        Route::get('processingAutoSettlementOrderUpdate', function () {
            Artisan::call('settlement_processing_order:update');
            return 'Please wait few minutes.';
        })->middleware('throttle:1,5');

        Route::get('processingDMTOrderUpdate', function () {
            Artisan::call('dmt_transaction_status:update');
            return 'Please wait few minutes.';
        })->middleware('throttle:1,5');
        
        
      
        
        // Main view
    Route::get('transfer-return', [TransferDataController::class, 'index'])->name('admin.transfer-return.index');
    Route::get('users/all', [TransferDataController::class, 'Users'])->name('admin.transfer-return.users');
    Route::get('services', [TransferDataController::class, 'services'])->name('admin.transfer-return.services');
    Route::post('update-order-status', [AdminController::class, 'updateStatus'])->name('admin.transfer-return.updateStatus');
    
    // DataTables fetch endpoint
    Route::post('fetch/transferData/{id}', [TransferDataController::class, 'fetch'])->name('admin.transfer-return.fetch');
    
    // Transfer endpoints
    Route::post('transfer-data/create', [TransferDataController::class, 'createTransfer'])->name('admin.transfer-data.create');
    
    // Return endpoints
    Route::post('return-data/create', [TransferDataController::class, 'createReturn'])->name('admin.return-data.create');
    // Transaction details
    Route::get('transfer-data/details/{id}', [TransferDataController::class, 'getDetails'])->name('admin.transfer-data.details');
    
    // Retry failed transaction
    Route::post('transfer-data/retry/{id}', [TransferDataController::class, 'retryTransaction'])->name('admin.transfer-data.retry');       

        Route::prefix('accounts')->group(function () {
            Route::post('profile-change-password', [UserController::class, 'profileChangePassword']);
            Route::post('profile-update', [UserController::class, 'updateProfile']);
            Route::post('notice-update', [UserController::class, 'updateProfileNotice']);
            // Route::post('user-business-profile-update', [UserController::class, 'businessProfileUpdate']);
            Route::post('admin-transfer-amount', [UserController::class, 'adminTransferAmount'])->middleware('throttle:1,1');
            Route::post('sdk/status', [UserController::class, 'sdkStatus']);
            Route::post('matm/status', [UserController::class, 'matmStatus']);
            Route::post('autoSettlement/status', [UserController::class, 'autoSettlementStatus']);
            Route::post('load_money_request/status', [UserController::class, 'loadMoneyStatus']);
            Route::post('internal-transfer/status', [UserController::class, 'internalTransferStatus']);
            Route::post('claimback', [UserController::class, 'claimback'])->middleware('throttle:2,1');
            Route::post('threshold', [UserController::class, 'threshold'])->middleware('throttle:2,1');
            Route::post('sendKYCAttachment', [UserController::class, 'sendKYCAttachment']);
        });

        // End
        //ADMIN TESTING URL
        Route::post('test/{type}/{id?}/{returntype?}', [TestCommonController::class, 'fetchData']);
        Route::get('orders-list/{id}', [AdminPayoutController::class, 'order']);
        // END TEST
        
        Route::get('/dashboard', [AdminController::class, 'index']);
        Route::get('/filterutr/{id}', [AdminController::class, 'filterutr']);
        Route::get('dashboard/balances', [AdminController::class, 'dashboardBalances']);
        Route::post('data/{service}/{type?}',[DashboardController::class,'getRecords']);
        Route::post('dashboard/active-user', [ActiveUserController::class, 'getActiveTxnByUser']);
        Route::post('dashboard/latest-user', [ActiveUserController::class, 'getLatestUserSignup']);
        Route::post('dashboard/active-user/txn-details', [ActiveUserController::class, 'getActiveTxnDetail']);
        Route::get('/getBusinessInfo/{id}', [AdminController::class, 'getBusinessInfo']);
        Route::get('orders', [AdminController::class, 'ordersList']);
        Route::get('bulk', [AdminController::class, 'bulkPayoutList']);
        Route::get('switching', [AdminController::class, 'switching']);
        Route::post('switch/update', [AdminController::class, 'switchUpdate']);
        Route::post('payinswitch/update', [AdminController::class,'payinswitchUpdate']);
        Route::get('contacts', [AdminController::class, 'contactList']);
        Route::post('contacts/add', [ContactController::class, 'store']);
        Route::get('getContactByUserId/{id}', [ContactController::class, 'getContactByUserId']);
        Route::post('orders/add', [OrderController::class, 'addOrder'])->middleware('throttle:1,1');;
        Route::get('transactions', [AdminController::class, 'allTransaction']);
        Route::get('serviceRequest', [AdminController::class, 'serviceActivationReq']);
        Route::get('serviceActivate/{id}', [AdminController::class, 'serviceActivate']);
        Route::get('payingserviceActivate/{id}', [AdminController::class, 'enablepayingapi']);
        Route::get('web-service-activate/{id}', [AdminController::class, 'webServiceActivate']);
        Route::get('api-service-activate/{id}', [AdminController::class, 'apiServiceActivate']);
        Route::get('upi-initiation', [AdminController::class, 'upiInitiation']);
        Route::get('upi-collection', [AdminController::class, 'upiCollection']);
        Route::get('all-upi-transactions', [CommonController::class, 'payinlist'])->name('admin.payin-list');
        Route::get('upiMerchant', [AdminController::class, 'upiMerchant']);
        Route::get('upiCallback', [AdminController::class, 'upiCallback']);
        Route::get('smart-collcet/merchants', [AdminController::class, 'scMerchants']);
        Route::get('smart-collect/callbacks', [AdminController::class, 'scCallbacks']);
        Route::get('va/clients', [AdminController::class, 'vaClients']);
        Route::get('va/callbacks', [AdminController::class, 'vaCallbacks']);
        Route::get('validation-suite/transactions', [AdminController::class, 'validationSuiteTransactions']);
        Route::get('van-callback', [AdminController::class, 'vanCallback']);
        Route::get('profile', [AdminController::class, 'profile']);
        Route::get('profileOpenByAdmin/{userId}', [AdminController::class, 'profileOpenBySupport']);
        Route::get('bulkExport/{batch_id}', [BulkPayoutController::class, 'exportBulkPayout']);
        Route::get('userprofile/status/{id}', [AdminController::class, 'userprofile']);
        Route::post('reseller',[AdminController::class,'assignUsers'])->name('assign.reseller');
        Route::post('fetchReport/{id?}/{returntype?}', [CommonController::class, 'fetchReportData']);
        Route::post('fetch-reports/{service}', [AdminController::class, 'totalAmountReportsAll']);
        Route::post('fetch/{type}/{id?}/{returntype?}', [CommonController::class, 'fetchData']);
        Route::get('users', [AdminController::class, 'userList']);
        Route::get('users/video-kyc', [AdminController::class, 'userVideoKycList']);
        Route::post('users/video-kyc', [AdminController::class, 'updateVideoKycStatus']);
        Route::get('users/{type}/{userId?}', [AdminController::class, 'getList']);
        Route::get('user/{id}', [AdminController::class, 'userprofile']);
        Route::get('user/userdetails/{id}', [AdminController::class, 'userDetails']);
        Route::get('reports/{service}', [AdminController::class, 'transactionReport']);
        Route::post('reports/{service}', [AdminController::class, 'transactionReport']);
        Route::post('deductUpiFee',[AdminController::class,'upiCallbackAmount']);
        Route::post('/order/reversed',  [AdminController::class, 'orderReversed']);
        Route::post('/order/updateUTR',  [AdminController::class, 'updateUTR']);
        Route::post('/order/statuscheck',[AdminController::class,'statusCheck']);
        Route::post('update-lean-amount', [AdminController::class, 'updateLeanAmount']);
        Route::post('fetch-lean-amount', [AdminCommonController::class, 'fetchLeanAmount']);

        Route::post('upiTotalAmount',[AdminController::class,'getUpiAmount']);
        Route::post('serviceValueUpdate',[AdminController::class,'serviceValueUpdate']); 
        Route::get('update-van-info', [AutoCollectController::class, 'editVanEmailPhone']);
        Route::get('status-van-cf/{vanStatus}/{offset}/{limit}', [AutoCollectController::class, 'inactiveVanCfMerchants'])->whereNumber(['vanStatus','offset','limit']);
        Route::get('status-partner-van/{vanStatus}/{offset}/{limit}', [AutoCollectController::class, 'inactivePartnerVanMerchants'])->whereNumber(['vanStatus','offset','limit']);
        // Route::get('status-upi-sc/{userId}/{vanStatus}/{offset}/{limit}', [AutoCollectController::class, 'updateAccountStatusMerchants'])->whereNumber(['userId','vanStatus','offset','limit']);

        Route::get('auto-settlements', [AdminAutoSettlementController::class, 'index']);
        Route::post('createSettlement', [AdminAutoSettlementController::class, 'newSettlementLog']);
        Route::get('settlementStatus/{id}/{stmlrefid}', [AdminAutoSettlementController::class, 'settlementStatus']);
        Route::get('webhook-logs', [AdminController::class, 'viewWebhookLogs']);
        Route::post('webhook-logs', [AdminController::class, 'getWebhookLogs']);
        Route::get('user-api-logs', [AdminController::class, 'viewUserApiLogs']);
        Route::post('user-api-logs', [AdminController::class, 'getUserApiLogs']);

        Route::get('api-logs', [AdminController::class, 'viewApiLogs']);
        Route::post('api-logs', [AdminController::class, 'getApiLogs']);

        Route::get('aeps-transactions', [AdminController::class, 'viewAepsTransactions']);
        Route::post('aeps-transactions', [AdminController::class, 'getAepsTransactions']);
        Route::get('aeps-transactions-details/{id}', [AdminController::class, 'viewAepsTransactionDetails']);
        Route::post('aeps-transactions-details', [AdminController::class, 'getAepsTransactionsDetails']);
        
        // Reconcile Start
        Route::get('reconcile', [ReconcileController::class, 'index']);
        Route::post('reconcileReport', [ReconcileController::class, 'reconcileReport']);
        // Reconcile End
        Route::prefix('users-bank')->group(function () {
            Route::get('/', [UserBankListController::class, 'bankListView']);
            Route::get('/{id}', [UserBankListController::class, 'bankListView']);
            Route::post('add-new-banks', [UserBankListController::class, 'addNewBanks']);
            Route::post('get-bank', [UserBankListController::class, 'getUserBank']);
            Route::post('update-banks-info', [UserBankListController::class, 'updateBanksInfo']);
            Route::post('update-bank-status', [UserBankListController::class, 'updateBankStatus']);
            Route::post('update-primary-status', [UserBankListController::class, 'updatePrimaryStatus']);
            Route::post('verify-bank-account', [UserBankListController::class, 'verifyBankAccount']);
            Route::post('verify-bank-account/final', [UserBankListController::class, 'verifyBankAccountApprove']);
            Route::post('delete/{action}', [UserBankListController::class, 'deleteActions']);
            Route::post('report/{service}/{userId?}', [UserBankListController::class, 'reportsAll']);
        });

        Route::prefix('dispute-transactions')->group(function () {
            Route::get('upi-stack', [DisputedTxnController::class, 'upiStack']);
            Route::get('orders', [DisputedTxnController::class, 'smartPayout']);
            Route::post('upi-stack/submit', [DisputedTxnController::class, 'upiStackSubmit']);
            Route::post('upi-stack/final-submit', [DisputedTxnController::class, 'upiStackFinalSubmit']);

            // AEPS
            Route::get('aeps-txn', [DisputedTxnController::class, 'aepsTXN']);
            Route::post('aeps-fetch/submit', [DisputedTxnController::class, 'aepsTXNSubmit']);
            Route::post('aeps-fetch/final-submit', [DisputedTxnController::class, 'aepsFinalSubmit']);
            
            Route::get('smart-collect', [DisputedTxnController::class, 'smartCollect']);
            Route::post('smart-collect/submit', [DisputedTxnController::class, 'smartCollectSubmit']);
            Route::post('smart-collect/final-submit', [DisputedTxnController::class, 'smartCollectFinalSubmit']);

            Route::post('report/{service}', [DisputedTxnController::class, 'totalAmountReportsAll']);
        });


        Route::prefix('partners-van')->group(function () {
            Route::get('ebuz-list', [PartnersVanController::class, 'ebuzzVanList']);
            Route::post('ebuz-list/upload-kyc-doc', [PartnersVanController::class, 'uploadEbuzzVanKycDocs']);
            Route::get('edit-info', [PartnersVanController::class, 'editInfo']);
            Route::get('get-info/{bizzId}', [PartnersVanController::class, 'getBizzInfo'])->whereNumber('bizzId');
            Route::post('edit-info/submit', [PartnersVanController::class, 'editInfoSubmit']);
            Route::post('report/{service}', [PartnersVanController::class, 'reportsAll']);
        });

        Route::prefix('smart-collect-van')->group(function () {
            Route::get('edit-info', [SmartCollectController::class, 'editInfo']);
            Route::get('get-info/{bizzId}', [SmartCollectController::class, 'getBizzInfo'])->whereNumber('bizzId');
            Route::post('edit-info/submit', [SmartCollectController::class, 'editInfoSubmit']);
            Route::post('report/{service}', [SmartCollectController::class, 'reportsAll']);
        });
        // User Status Change
        Route::post('users/statusChange', [AdminController::class, 'userStatusChange']);
        Route::get('load-money-request', [AdminController::class, 'loadMoneyList']);
        Route::post('load-money-request/{action}', [AdminController::class, 'loadMoneyListUpdate']);
        Route::get('adminlist',[AdminController::class,'adminList']);
        Route::get('roles',[AdminController::class,'roles']);
        Route::post('roles/changeStatus',[AdminController::class,'changeStatusRole']);
        Route::post('roles/add',[AdminController::class,'addRole']);
        Route::get('user/userpermission/{id}',[AdminController::class,'userPermission']);
        Route::post('user/adduserpermission/{id}',[AdminController::class,'addUserPermission']);
        Route::get('roles/userList/{id}',[AdminController::class,'roleUserList']);
        Route::get('upi/credit-by-userid/{userId}', [BulkUpiCreditCtrl::class, 'index']);
        // Route::get('upi/credit-by-utr/{utr}', [BulkUpiCreditCtrl::class, 'upiCreditUtr']);

        Route::get('allreports', [ReportController::class, 'index']);
        Route::get('allreports/excelDownloadLink/{id}', [ReportController::class, 'excelDownloadLink']);
        Route::post('allreports/ajaxGenerateExcelFile', [ReportController::class, 'ajaxGenerateExcelFile']);
        Route::get('allreports/getCountRecord', [ReportController::class, 'getCountRecord']);
        Route::get('allreports/excel/download', [ReportController::class, 'excelDownload'])->name('allreports/excel/download');
        Route::post('allreports/{service}', [ReportController::class, 'transactionReport']);
        Route::post('removeExportFile/{id}', [ReportController::class, 'removeExportFile']);

        Route::prefix('global-billing')->group(function () {
            Route::get('rules', [GlobalBillingController::class, 'index']);
            Route::post('update-rules', [GlobalBillingController::class, 'editFeesAndRules']);
            Route::post('service/add', [GlobalBillingController::class, 'addNewService']);
            Route::post('service/update', [GlobalBillingController::class, 'updateService']);
            Route::post('products', [GlobalBillingController::class, 'updateProductList']);
            Route::post('product-fee', [GlobalBillingController::class, 'updateProductFeeList']);
            Route::post('products/fetch-list', [GlobalBillingController::class, 'productList']);
            Route::post('products/fetch-fee-list', [GlobalBillingController::class, 'productFeeList']);
            Route::get('status/{action}/{id}', [GlobalBillingController::class, 'statusActions'])->whereNumber('id');
            Route::post('data-table/{service}/{id?}/{returntype?}', [GlobalBillingController::class, 'datatableReports']);
        });

        Route::prefix('custom-billing')->group(function () {
            Route::get('rules', [DynamicBillingController::class, 'manageSchemesAndRules']);
            Route::post('scheme-rule/add-schemes', [DynamicBillingController::class, 'addNewSchemesAndRules']);
            Route::post('scheme-rule/edit-schemes', [DynamicBillingController::class, 'editSchemesAndRules']);
            Route::post('scheme-rule/fetch-list', [DynamicBillingController::class, 'listSchemesAndRules']);
            Route::post('assign-scheme', [DynamicBillingController::class, 'assignScheme2User']);
            Route::post('delete/{action}', [DynamicBillingController::class, 'deleteActions']);
            Route::post('status/{action}', [DynamicBillingController::class, 'statusActions']);
            Route::post('data-table/{service}/{id?}/{returntype?}', [DynamicBillingController::class, 'datatableReports']);
        });

        Route::prefix('cafee')->group(function(){
            Route::get('search-by-utr/{utr}', [AutoCollectApisController::class, 'searchByUTR']);
            Route::get('search-by-id/{refId}', [AutoCollectApisController::class, 'searchByRefId']);
            Route::get('search-by-acc/{accId}', [AutoCollectApisController::class, 'searchByAccId']);
            Route::get('recent-payments', [AutoCollectApisController::class, 'recentPayments']);
        });

        Route::prefix('messages')->group(function(){
            Route::get('list',[MessageController::class,'getList']);
            Route::post('addMessage',[MessageController::class,'addMessage']);
            Route::post('sendEmail',[MessageController::class,'sendEmail']);
            Route::post('deleteMessage/{id}',[MessageController::class,'deleteMessage']);
            Route::post('viewMessage/{id}',[MessageController::class,'viewMessage']);
        });
        
        Route::prefix('aeps')->group(function(){
            Route::get('agents',[AdminController::class,'AEPSAgentsList']);
            Route::get('transactions',[AdminController::class,'AEPSTransactionList']);
            Route::post('merchantList',[AdminController::class,'merchantList']);
            Route::post('changeAgentStatus',[AdminController::class,'changeAgentStatus']);
            Route::get('viewAgents/{id}',[AdminController::class,'viewAEPSAgents']);
            Route::post('changeStatus/{id}',[AdminController::class,'changeKycStatus']);
            Route::post('paytmkyc',[AdminController::class,'updateKYC']);

            Route::post('/status/update',[AdminController::class,'aepsStatusUpdate']);
            Route::post('/discrepancy/status',[AdminController::class,'aepsStatusDiscrepancy']);
        });

        Route::prefix('van/eb')->group(function(){
            Route::post('create', [EasebuzzVanController::class, 'generateVan']);
            Route::post('generate-info', [EasebuzzVanController::class, 'generateInfo']);
            Route::post('change-status', [EasebuzzVanController::class, 'updateVanStatus']);
            Route::post('update-van', [EasebuzzVanController::class, 'updateVanInfo']);
        });

        Route::prefix('van/ob')->group(function(){
            Route::post('create', [OBVanController::class, 'generateVan']);
        });

        Route::prefix('recharges')->group(function(){
            Route::get('/',[AdminRechargeController::class,'index']);
            Route::post('/status/update',[AdminRechargeController::class,'rechargeStatusUpdate']);
            Route::get('/discrepancy/status/{refid}',[AdminRechargeController::class,'rechargeStatusDiscrepancy']);
        });
        Route::get('ocr',[AdminOCRController::class,'index']);
        Route::get('dmt',[AdminDMTController::class,'index']);
        Route::get('pan',[AdminPANController::class,'index']);
        Route::get('pan/agents',[AdminPANController::class,'panAgent']);
        Route::get('insurance/agents',[AdminInsuranceController::class,'index']);
        Route::prefix('van/rp')->group(function(){
            Route::post('create', [RazPayVanController::class, 'generateVan']);
        });

        Route::post('get/{type}/{id?}/{returntype?}', [AdminCommonController::class, 'fetchData']);

        Route::prefix('manual-settlement')->group(function () {
            Route::get('upi-stack', [ManualSettlementController::class, 'viewUpiStackSettle']);
            Route::post('user', [ManualSettlementController::class, 'manualSettlementTrigger']);

            Route::post('upi-stack', [ManualSettlementController::class, 'fetchUpiStackSettle']);
            Route::post('upi-stack-submit', [ManualSettlementController::class, 'submitUpiStackSettle']);
    
            Route::get('smart-collect', [ManualSettlementController::class, 'viewSmartCollectSettle']);
            Route::post('smart-collect', [ManualSettlementController::class, 'fetchSmartCollectSettle']);
            Route::post('smart-collect-submit', [ManualSettlementController::class, 'submitSmartCollectSettle']);
            Route::post('report/{service}', [ManualSettlementController::class, 'reportsAll']);
        });

        Route::prefix('offer')->group(function(){
            Route::get('offer-list',[OfferController::class,'index']);
            Route::post('add-offer',[OfferController::class,'addOffer']);
            Route::get('getOffer/{id}',[OfferController::class,'getOffer']);
            Route::get('category-list',[OfferController::class,'categoryList']);
            Route::post('add-category',[OfferController::class,'addCategory']);
            Route::get('getOfferCategory/{id}',[OfferController::class,'getOfferCategory']);
        });

    });
});


Route::group(['middleware' => ['auth']], function () {
    Route::prefix('graphs')->group(function(){
        Route::post('payout/{type}', [GraphController::class, 'graphPayout']);
        Route::post('aeps/{type}', [GraphController::class, 'graphAeps']);
        Route::post('upi-stack/{type}', [GraphController::class, 'graphUpiStack']);
        Route::post('primary-fund', [GraphController::class, 'graphPrimaryFund']);
        Route::post('verification', [GraphController::class, 'graphValidationSuite']);
        Route::post('virtual-account', [GraphController::class, 'graphVirtualAccount']);
        Route::post('smart-collect', [GraphController::class, 'graphSmartCollect']);
        Route::post('dmt/{type}', [GraphController::class, 'graphDmt']);
        Route::post('matm/{type}', [GraphController::class, 'graphMatm']);
        Route::post('recharge/{type}', [GraphController::class, 'graphRecharge']);
        Route::post('pan-card/{type}', [GraphController::class, 'graphPancard']);
    });
});


Route::get('status-upi-sc/{userId}/{vanStatus}/{offset}/{limit}', [AutoCollectController::class, 'updateAccountStatusMerchants'])->whereNumber(['userId','vanStatus','offset','limit']);
Route::post('logout', '\App\Http\Controllers\Auth\LoginController@logout')->name('logout');

// Route::get('sendUpiCallbackEmail', [SystemEmailController::class, 'SendEmailUpiCallback']);
// Route::get('sendOrderEmail', [SystemEmailController::class, 'sendOrderEmail']);
// Route::get('sendContactEmail', [SystemEmailController::class, 'sendContactEmail']);
Route::get('sendUpiTransactionEmail/{transactionType}', [SystemEmailController::class, 'sendUpiTransactionEmail']);
Route::get('checkAccountBalance', [SystemEmailController::class, 'checkAccountBalance']);
Route::get('sendDailyTransactionData', [SystemEmailController::class, 'sendDailyTransactionData']);

Route::group(['prefix' => 'api/callbacks/iblcallbacks'], function () {
    Route::any('{api}', [IblCallbackController::class, 'callback']);
});

Route::group(['prefix' => 'api/callbacks'], function () {
    Route::any('bankopen', [BankopenCallbackController::class, 'callback']);
    Route::any('razorpay/webhook', [RazorPayCallbackController::class, 'callback']);
    Route::post('bankopen', [BankopenCallbackController::class, 'callback']);
    Route::any('{api}', [CallbackController::class, 'callback']);
});

Route::group(['prefix' => 'api/callbacks/aeps'], function () {
    Route::any('{api}', [AEPSCallbackController::class, 'callback']);
});


Route::group(['prefix' => 'api/callbacks/pan'], function () {
    Route::any('{api}', [PANCallbackController::class, 'callback']);
});

Route::group(['prefix' => 'api/callbacks/recharge'], function () {
    Route::any('{api}', [RechargeCallbackController::class, 'callback']);
});

Route::group(['prefix' => 'api/callbacks/add-funds'], function () {
    Route::any('{api}', [FundCallbackController::class, 'callback']);
});

Route::group(['prefix' => 'api/callbacks/payouts'], function () {
    Route::any('{api}', [PayoutCallbackController::class, 'callback']);
});


// Route::group(['prefix' => 'api/callbacks'], function () {
//     Route::any('bankopen', [BankopenCallbackController::class, 'callback']);
// });

Route::get('admin/download-excel',[ReportController::class,'downloadUser']);
Route::post('admin/update-root',[AdminController::class,'updatePayoutRoot']);

Route::fallback(function (Request $request) {
    $header = $request->header();
    $resp['code'] = "0x0205";
    $resp['status'] = "FAILURE";
    $resp['message'] = "RESOURCE NOT FOUND";
    $resp['ip'] = isset($header["cf-connecting-ip"][0]) ? $header["cf-connecting-ip"][0] : $request->ip();
    $resp['userAgent'] = isset($header["user-agent"][0]) ? $header["user-agent"][0] : "";
    $resp['country'] = isset($header["cf-ipcountry"][0]) ? $header["cf-ipcountry"][0] : "";
    $resp['ts'] = date('Y-m-d h:i:s');
    return $resp;
});
Route::get('timeout' , [LoginController::class , 'timeout']);
Route::get('resend' , [LoginController::class , 'resendOtp']);
Route::post('/verifyNumber', [LoginController::class , 'verifyNumber']);
Route::post('/checkNumberOtp', [LoginController::class , 'checkNumberOtp']);
Route::post('/verifyEmail', [LoginController::class , 'verifyEmail']);
Route::post('/checkEmailOtp', [LoginController::class , 'verifyEmailOtp']);

});


Route::get('/send-email-otp', function () {
    // Sample data
    $recipientEmail = 'sav7crack@gmail.com'; // Replace with the recipient's email
    $otp = '123456'; // Replace with generated OTP
    $name = 'Recipient Name'; // Replace with the recipient's name
    $user = DB::table('users')->select('*')->where('email' , $recipientEmail)->first();
    try {
        // Send email directly
        // Mail::to($recipientEmail)->send(new SendEmailOtp($otp, $user));
        dispatch(new SendEmailOtpJob($recipientEmail, $otp, $user));
        return response()->json([
            'message' => 'Email sent successfully to ' . $recipientEmail,
            'status' => true,
        ]);
    } catch (\Throwable $th) {
        return response()->json([
            'message' => 'Failed to send email: ' . $th->getMessage(),
            'status' => false,
        ]);
    }
    
    
    
});


Route::get('/privacy', function () {
    return view('policies.privacy_policy');
});
Route::get('/refund', function () {
    return view('policies.refund');
});





Route::prefix('admin')->name('admin.')->group(function () {
    // Blog posts
    Route::controller(BlogController::class)->group(function () {
        Route::get('/blog', 'index')->name('blog.index');
        Route::get('/blog/create', 'create')->name('blog.create');
        Route::post('/blog', 'store')->name('blog.store');
        Route::get('/blog/{id}/edit', 'edit')->name('blog.edit');
        Route::get('/blog/{id}/show', 'edit')->name('blog.show');
        Route::put('/blog/{id}', 'update')->name('blog.update');
        Route::delete('/blog/{id}', 'destroy')->name('blog.destroy');
        Route::post('/blog/upload-image', 'uploadImage')->name('blog.upload.image');
    });

    // Blog categories
    Route::controller(BlogCategoryController::class)->group(function () {
        Route::get('/blog/categories', 'index')->name('blog.categories.index');
        Route::post('/blog/categories', 'store')->name('blog.categories.store');
        Route::put('/blog/categories/{id}', 'update')->name('blog.categories.update');
        Route::delete('/blog/categories/{id}', 'destroy')->name('blog.categories.destroy');
    });
});
Route::get('/sessions', function () {
    return response()->json(session()->all());
});

Route::get('/payment', function () {
    return view('payments.payments'); // This loads resources/views/payments.blade.php
})->name('payment.form');

// Handle the payment request
Route::post('/mmoney/pay', [PaymentController::class, 'initiatePayment'])->name('mmoney.pay');

// Handle the callback from mMoney
Route::post('/mmoney/callback', [PaymentController::class, 'handleCallback'])->name('mmoney.callback');
// Public-facing blog routes
Route::get('/sendEmail' , [EmailVerificationController::class  , 'sendEmail'])->name('sendEmail');
Route::get('/verify-email' , [EmailVerificationController::class  , 'verifyToken'])->name('verifyToken');

Route::post('/auth_signup', [AuthController::class, 'signup'])->name('auth_sign');
Route::post('/auth_login', [AuthController::class, 'login'])->name('auth_login');
// Route::get('/admin', [AuthController::class, 'showadminloginform'])->name('auth_adminlogin');
Route::post('/adminlogin', [AuthController::class, 'adminlogin'])->name('auth_adminloginform');
// Route::post('/auth_logout', [AuthController::class, 'logout'])->name('auth_logout');
Route::get('/payout-print-slip/{bank_reference}', [CommonController::class, 'printSlip'])->name('payout.print.slip');

// here is the switchPayinController
Route::post('switchpayin',[SwitchPayinController::class,'handlePayin'])->name('SwitchPayin')->middleware('auth');
Route::post('callbacks/{type}', [SwitchPayinController::class, 'switchCallback']);
Route::get('callbacks/{type}', [SwitchPayinController::class, 'switchCallbackInGetMethod']);

Route::post('checkStatus/{client_txnid}',[SwitchPayinController::class, 'switchPayinCheckStatus']);
Route::get('balance/{user_id}',[SwitchPayinController::class, 'addwalletAmount']);

