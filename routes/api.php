<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\UserController;
use App\Http\Controllers\frontend\AdminController;
use App\Http\Controllers\frontend\ExpenseController;
use App\Http\Controllers\frontend\OwnerController;
use App\Http\Controllers\frontend\MasonAdvanceController;
use App\Http\Controllers\frontend\LaborEntryController;
use App\Http\Controllers\frontend\MaterialController;
use App\Http\Controllers\frontend\ReportController;
use App\Http\Controllers\frontend\PackageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['UserGuestApi', 'ResponseMiddleware'])->group(function () {
    Route::post('login', [UserController::class, 'login']);
    Route::post('admin-login', [UserController::class, 'adminLogin']);

    
    Route::match(['get', 'post'],'signup', [UserController::class, 'signup']);
    Route::match(['get', 'post'],'otp/{validate_string}/{otp_for?}', [UserController::class, 'otp']);
    Route::match(['get', 'post'],'resend-otp/{validate_string}/{type}', [UserController::class, 'resendOtp']);
    
    Route::post('forget-password', [UserController::class, 'forgot_password']);
    Route::post('reset-password/{validate_string}', [UserController::class, 'reset_password']);

    Route::get('privacy-policy', [UserController::class, 'privacyPolicy']);
    Route::get('terms-and-Conditions', [UserController::class, 'termsAndConditions']);
    Route::get('help-and-support', [UserController::class, 'helpAndSupport']);
    Route::get('about-us', [UserController::class, 'aboutUs']);
    Route::get('shipping-policy', [UserController::class, 'shippingPolicy']);
    Route::get('refund-policy', [UserController::class, 'refundPolicy']);
    Route::get('social-media-links', [UserController::class, 'socialMediaLinks']);

    Route::post('social-login/callback', [UserController::class, 'socialLoginCallback']);
    Route::post('contact-us', [UserController::class, 'contactUs']);
    Route::get('intro-screen', [UserController::class, 'introScreen']);
    Route::get('masters', [UserController::class, 'masters']);
    Route::get('faqs', [UserController::class, 'faqs']);
    Route::get('supervisor-list', [AdminController::class, 'supervisorList']);


    Route::post('paytr/payment/api', [App\Http\Controllers\frontend\PayTRController::class, 'paymentRequestapi']);
Route::post('paytr/notification/api', [App\Http\Controllers\frontend\PayTRController::class, 'paymentNotificationpi']);

Route::get('/package-list', [PackageController::class, 'index']);      

});

Route::middleware(['UserAuthApi', 'ResponseMiddleware'])->group(function () {
    Route::get('profile-setting', [UserController::class, 'manageProfile']);
    Route::post('update-profile-setting', [UserController::class, 'updatePersonDetails']);

    Route::get('logout', [UserController::class, 'logout']);
    // Route::post('update-profile-details', [UserController::class, 'updateProfileDetails']);

    Route::post('account-settings', [UserController::class, 'accountSettings']);
    

    Route::post('update-notification-setting', [UserController::class, 'updateSetting']);

    // Route::get('notifications', [UserController::class, 'notifications']);
    Route::get('/delete-account', [UserController::class, 'userDestroy']);
    Route::get('/update-language', [UserController::class, 'updateLanguage']);

    Route::match(['get', 'post'], 'categories/{catId?}', [UserController::class, 'categoryList']);
    Route::match(['get', 'post'], 'product-action', [UserController::class, 'productAction']);


    Route::get('get-products', [UserController::class, 'getProducts']);
    Route::match(['get', 'post'],'add-product', [UserController::class, 'addProduct']);
    Route::get('category-colors-list/{id}', [UserController::class, 'categoryColorsList']);
 
    // Route::match(['get', 'post'],'edit-product/{id}', [DemoUserController::class, 'editProduct']);   
    
    Route::get('get-profile', [UserController::class, 'getProfile']);
    Route::get('product-details/{id?}', [UserController::class, 'productDetails']);
    Route::post('update-product/{id?}', [UserController::class, 'updateProduct']);
    Route::get('delete-product/{id?}', [UserController::class, 'deleteProduct']);


    Route::get('/businesses', [AdminController::class, 'indexBusiness']);
    Route::post('/businesses', [AdminController::class, 'storeBusiness']);
    Route::post('/businesses/{id}', [AdminController::class, 'updateBusiness']);
    Route::post('/businesses-delete/{id}', [AdminController::class, 'destroyBusiness']);

    
    Route::prefix('construction-sites')->group(function () {
        Route::get('/', [AdminController::class, 'indexConstructionSite']); 
        Route::post('/', [AdminController::class, 'storeConstructionSite']); 
        Route::post('/{id}', [AdminController::class, 'updateConstructionSite']); 
        Route::post('/delete/{id}', [AdminController::class, 'destroyConstructionSite']);
    });


    Route::prefix('labor-wages')->group(function () {
      Route::get('/', [AdminController::class, 'indexLaborWage']);
      Route::post('/', [AdminController::class, 'createOrUpdateLaborWage']); 
    });

    Route::prefix('material-categories')->group(function () {
      Route::get('/', [AdminController::class, 'indexMaterialCategory']); 
      Route::post('/', [AdminController::class, 'storeMaterialCategory']);
      Route::post('/{id}', [AdminController::class, 'updateMaterialCategory']);
      Route::post('/delete/{id}', [AdminController::class, 'destroyMaterialCategory']); 
    });


    Route::prefix('member')->group(function () {
      Route::get('/', [AdminController::class, 'indexMember']);    
      Route::post('/', [AdminController::class, 'storeMember']);   
      Route::post('/{id}', [AdminController::class, 'updateMember']);
      Route::post('/delete/{id}', [AdminController::class, 'destroyMember']); 
    });

    Route::post('/change-password', [AdminController::class, 'changePassword']);

    Route::prefix('expenses')->group(function () {
      Route::get('/', [ExpenseController::class, 'index']); 
      Route::post('/', [ExpenseController::class, 'store']); 
      Route::get('/{id}', [ExpenseController::class, 'show']); 
      Route::post('/{id}', [ExpenseController::class, 'update']); 
      Route::post('/delete/{id}', [ExpenseController::class, 'destroy']); 
    });
   Route::prefix('cash-logs')->group(function () {
     Route::get('/', [ExpenseController::class, 'indexCashLog']);
     Route::post('/', [ExpenseController::class, 'storeCashLog']);
   });

    Route::prefix('owners')->group(function () {
      Route::get('/', [OwnerController::class, 'index']);
      Route::post('/', [OwnerController::class, 'store']);
      Route::get('/{id}', [OwnerController::class, 'show']);
      Route::post('/{id}', [OwnerController::class, 'update']);
      Route::post('/delete/{id}', [OwnerController::class, 'destroy']);
      Route::get('{ownerId}/logs', [OwnerController::class, 'listLogs']);
      Route::post('{ownerId}/logs', [OwnerController::class, 'addLog']);
      Route::post('logs/{logId}', [OwnerController::class, 'updateLog']);
      Route::post('logs-delete/{logId}', [OwnerController::class, 'deleteLog']);
      Route::get('{ownerId}/payments', [OwnerController::class, 'listPayments']);
      Route::post('{ownerId}/payments', [OwnerController::class, 'addPayment']);
      Route::post('payments/{paymentId}', [OwnerController::class, 'updatePayment']);
      Route::post('payments-delete/{paymentId}', [OwnerController::class, 'deletePayment']);
   });

   Route::prefix('mason-advances')->group(function () {
    Route::get('/', [MasonAdvanceController::class, 'index']);
    Route::post('/', [MasonAdvanceController::class, 'store']);
    Route::get('/{id}', [MasonAdvanceController::class, 'show']);
    Route::post('/{id}', [MasonAdvanceController::class, 'update']);
    Route::post('/delete/{id}', [MasonAdvanceController::class, 'destroy']);
    Route::post('/status/{id}', [MasonAdvanceController::class, 'statusChange']);
});

  Route::prefix('labor-entries')->group(function () {
    Route::get('/', [LaborEntryController::class, 'index']);
    Route::post('/', [LaborEntryController::class, 'store']);
    Route::get('/{id}', [LaborEntryController::class, 'show']);
    Route::post('/{id}', [LaborEntryController::class, 'update']);
    Route::post('/delete/{id}', [LaborEntryController::class, 'destroy']);
  });

  Route::prefix('materials')->group(function () {
    Route::get('/', [MaterialController::class, 'index']);
    Route::post('/', [MaterialController::class, 'store']);
    Route::get('/{id}', [MaterialController::class, 'show']);
    Route::post('/{id}', [MaterialController::class, 'update']);
    Route::post('/delete/{id}', [MaterialController::class, 'destroy']);
  });

Route::post('/site-images/upload', [AdminController::class, 'upload']);
Route::get('/site-images/{site_id}', [AdminController::class, 'getBySite']);

    Route::get('/dashboard', [AdminController::class, 'indexDashboard']);

   Route::prefix('reports')->group(function () {
      Route::get('/weekly-payouts', [ReportController::class, 'weeklyPayouts']);
      Route::get('/material-costs', [ReportController::class, 'materialCosts']);
      Route::get('/supervisor-flow', [ReportController::class, 'supervisorFlow']);
      Route::get('/detailed-logs', [ReportController::class, 'detailedLogs']);
      Route::get('/export/weekly-payouts', [ReportController::class, 'exportWeeklyPayouts']);
      Route::get('/export/material-costs', [ReportController::class, 'exportMaterialCosts']);
      Route::get('/export/supervisor-flow', [ReportController::class, 'exportSupervisorFlow']);
      Route::get('/export/detailed-logs', [ReportController::class, 'exportDetailedLogs']);
   });

    Route::prefix('package')->group(function () {
   Route::get('/', [PackageController::class, 'index']);      
    Route::post('/', [PackageController::class, 'store']);    
      Route::get('/{id}', [PackageController::class, 'show']);     
    Route::post('/{id}', [PackageController::class, 'update']);     
    Route::post('/delete/{id}', [PackageController::class, 'destroy']);
  });
  Route::get('/export-full-db', [UserController::class, 'exportFullDatabase']);
Route::get('/user-subscriptions', [UserController::class, 'userSubscriptionList']);
Route::get('/transactions', [UserController::class, 'transactionsList']);

  Route::post('/package/create-order', [UserController::class, 'createPackageOrder']);
Route::post('/package/verify-payment', [UserController::class, 'verifyPackagePayment']);

Route::post('/settings', [UserController::class, 'storeOrUpdate']);
Route::get('/settings', [UserController::class, 'getSettings']);
Route::post('/site-change', [UserController::class, 'siteChange']);
Route::post('/plan-settings', [UserController::class, 'storeOrUpdatePlanSetting']);

Route::get('/user-plan-data', [UserController::class, 'userPlanData']);

});