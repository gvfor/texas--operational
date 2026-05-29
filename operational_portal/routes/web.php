<?php

use App\Http\Controllers\Admin\OperationsDashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\VisaController;

// -----------------------------------------------------------------------------
// PUBLIC ROUTES
// -----------------------------------------------------------------------------
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/password/reset', 'App\Http\Controllers\Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
Route::post('/password/email', 'App\Http\Controllers\Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
Route::get('/password/reset/{token}', 'App\Http\Controllers\Auth\ResetPasswordController@showResetForm')->name('password.reset');
Route::post('/password/reset', 'App\Http\Controllers\Auth\ResetPasswordController@reset')->name('password.update');


// -----------------------------------------------------------------------------
// PROTECTED ROUTES
// -----------------------------------------------------------------------------
Route::middleware(['auth'])->group(function () {
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Dashboard

    Route::get('/admin/dashboard', [OperationsDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // VISA APPLICATION ROUTES
    // Prefix URL: /admin/visa-applications/...
    // Name Prefix: admin.visas....
    Route::prefix('admin/visa-applications')->name('admin.visas.')->group(function() {
        
        // 1. STATUS LISTS (Must come BEFORE /{id})
        Route::get('/pending', [VisaController::class, 'pending'])->name('pending');
        Route::get('/approved', [VisaController::class, 'approved'])->name('approved');
        Route::get('/rejected', [VisaController::class, 'rejected'])->name('rejected');

        // 2. MAIN INDEX
        Route::get('/', [VisaController::class, 'index'])->name('index');

        // 3. SINGLE APPLICATION ACTIONS
        Route::post('/approve', [VisaController::class, 'approve'])->name('approve');
        Route::post('/reject', [VisaController::class, 'reject'])->name('reject');
        
        // 4. SPECIFIC ID ACTIONS (Must come AFTER specific pages)
        Route::get('/{id}', [VisaController::class, 'show'])->name('show');

       Route::post('/process', [VisaController::class, 'process'])->name('process');
       
    });

    // SALES VISA APPLICATION ROUTES (External API)
    Route::prefix('admin/sales-visa-applications')->name('admin.sales-visas.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\SalesVisaController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Admin\SalesVisaController::class, 'show'])->name('show');
        Route::post('/{id}/process', [\App\Http\Controllers\Admin\SalesVisaController::class, 'process'])->name('process');
        Route::post('/{id}/update-gov-ref', [\App\Http\Controllers\Admin\SalesVisaController::class, 'updateGovRef'])->name('update-gov-ref');
        Route::post('/{id}/approve', [\App\Http\Controllers\Admin\SalesVisaController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Admin\SalesVisaController::class, 'reject'])->name('reject');
    });

    // VFS APPOINTMENTS ROUTES (External API)
    Route::prefix('admin/vfs-appointments')->name('admin.vfs.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\VfsAppointmentController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Admin\VfsAppointmentController::class, 'show'])->name('show');
        Route::post('/{id}/status', [\App\Http\Controllers\Admin\VfsAppointmentController::class, 'updateStatus'])->name('status.update');
        Route::post('/{id}/update', [\App\Http\Controllers\Admin\VfsAppointmentController::class, 'update'])->name('update');
        Route::post('/{id}/process', [\App\Http\Controllers\Admin\VfsAppointmentController::class, 'process'])->name('process');
        Route::post('/{id}/update-vfs-ref', [\App\Http\Controllers\Admin\VfsAppointmentController::class, 'updateVfsRef'])->name('update-vfs-ref');
    });

    // HOLIDAY PACKAGES ROUTES (External API)
    Route::prefix('admin/holiday-packages')->name('admin.holidays.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\HolidayPackageController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Admin\HolidayPackageController::class, 'show'])->name('show');
        Route::post('/{id}/status', [\App\Http\Controllers\Admin\HolidayPackageController::class, 'updateStatus'])->name('status.update');
        Route::post('/{id}/process', [\App\Http\Controllers\Admin\HolidayPackageController::class, 'process'])->name('process');
        Route::post('/{id}/update-app-id', [\App\Http\Controllers\Admin\HolidayPackageController::class, 'updateAppId'])->name('update-app-id');
        Route::post('/{id}/documents', [\App\Http\Controllers\Admin\HolidayPackageController::class, 'uploadDocuments'])->name('upload-documents');
    });

});