<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AzureController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UploadSalesController;

Route::post('/login', [LoginController::class, 'Login']);
Route::post('/registration', [RegistrationController::class, 'store']);
Route::get('/checkStore', [RegistrationController::class, 'checkStore']);
Route::post('/setPassword', [RegistrationController::class, 'setPassword']);
Route::post('/setNewPassword', [RegistrationController::class, 'setNewPassword']);
// Route::get('/auth/azure/redirect', [AzureController::class, 'redirect']);
// Route::get('/auth/azure/callback', [AzureController::class, 'callback']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    
    /*
    |----------------RESELLER ----------------
    */
    Route::post('/save-sales', [UploadSalesController::class, 'store']);
    Route::get('/sales', [UploadSalesController::class, 'index']);
    Route::get('/sales/upload-promo', [UploadSalesController::class, 'uploadPromo']);
    Route::get('/sales/generateOR', [UploadSalesController::class, 'generateOrNumber']);
    Route::post('/sales/{id}', [UploadSalesController::class, 'update']);
    Route::get('/sales/summary', [UploadSalesController::class, 'getSalesSummary']);
    Route::get('/sales/my-rank', [UploadSalesController::class, 'getMyStoreRank']);
    Route::post('/scan-receipt', [UploadSalesController::class, 'scanReceipt']);

    
    /*
    |---------------- ADMIN ----------------
    */
    Route::get('/getPendingRegistrationCount', [RegistrationController::class, 'getPendingRegistrationCount']);
    Route::get('/getApprovedRegistrations', [RegistrationController::class, 'getApprovedRegistrations']);
    Route::get('/getrejectedRegistrations', [RegistrationController::class, 'getRejectedRegistrations']);
    Route::get('/getPendingRegistrations', [RegistrationController::class, 'getPendingRegistrations']);

    Route::post('/approveRegistration/{id}', [RegistrationController::class, 'approve']);
    Route::post('/rejectRegistration/{id}', [RegistrationController::class, 'reject']);

    Route::get('/getLeaderboard', [AdminDashboardController::class, 'getLeaderboard']);

    Route::get('/admin/getSalesSubmitted', [AdminDashboardController::class, 'getSalesSubmitted']);
    Route::get('/admin/getTotalSalesApproved', [AdminDashboardController::class, 'getTotalSalesApproved']);
    Route::post('/admin/{id}/approve', [AdminDashboardController::class, 'approve']);
    Route::post('/admin/{id}/verify', [AdminDashboardController::class, 'verify']);
    Route::post('/admin/{id}/reject', [AdminDashboardController::class, 'reject']);



    
    /*
    |---------------- LOGOUT ----------------
    */
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    });

});