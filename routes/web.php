<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// Warga
use App\Http\Controllers\Warga\LetterSubmissionController;

// Staff
use App\Http\Controllers\Staff\LetterVerificationController;
use App\Http\Controllers\Staff\ReportController;

// Kepala Desa
use App\Http\Controllers\KepalaDesa\ApprovalController;

// Admin
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\Admin\LetterTypeController;
use App\Http\Controllers\Admin\ServiceHourController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/village-profile', [HomeController::class, 'villageProfile'])->name('village.profile');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (ALL ROLES)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    | Profile (All Users)
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    /*
    |--------------------------------------------------------------------------
    | WARGA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:warga')
        ->prefix('warga')
        ->name('warga.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'warga'])->name('dashboard');

            Route::prefix('letters')->name('letters.')->group(function () {
                Route::get('/', [LetterSubmissionController::class, 'index'])->name('index');
                Route::get('/create/{letterType}', [LetterSubmissionController::class, 'create'])->name('create');
                Route::post('/store/{letterType}', [LetterSubmissionController::class, 'store'])->name('store');
                Route::get('/history', [LetterSubmissionController::class, 'history'])->name('history');
                Route::get('/{id}', [LetterSubmissionController::class, 'show'])->name('show');
                Route::get('/{id}/download', [LetterSubmissionController::class, 'download'])->name('download');
            });
        });

    /*
    |--------------------------------------------------------------------------
    | STAFF
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:staff')
        ->prefix('staff')
        ->name('staff.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');

            Route::prefix('letters')->name('letters.')->group(function () {
                Route::get('/', [LetterVerificationController::class, 'index'])->name('index');
                Route::get('/{id}', [LetterVerificationController::class, 'show'])->name('show');
                Route::post('/{id}/verify', [LetterVerificationController::class, 'verify'])->name('verify');
                Route::post('/{id}/reject', [LetterVerificationController::class, 'reject'])->name('reject');
                Route::post('/{id}/print', [LetterVerificationController::class, 'print'])->name('print');
            });

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::get('/export-pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
                Route::get('/export-excel', [ReportController::class, 'exportExcel'])->name('export.excel');
            });
        });

    /*
    |--------------------------------------------------------------------------
    | KEPALA DESA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:kepala_desa')
        ->prefix('kepala-desa')
        ->name('kepala-desa.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'kepalaDesa'])->name('dashboard');

            Route::prefix('approvals')->name('approvals.')->group(function () {
                Route::get('/', [ApprovalController::class, 'index'])->name('index');
                Route::get('/{id}', [ApprovalController::class, 'show'])->name('show');
                Route::post('/{id}/approve', [ApprovalController::class, 'approve'])->name('approve');
            });
        });

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

            Route::resource('users', UserManagementController::class)->except(['show']);

            Route::get('/village-profile', [VillageProfileController::class, 'edit'])
                ->name('village-profile.edit');
            Route::put('/village-profile', [VillageProfileController::class, 'update'])
                ->name('village-profile.update');

            Route::resource('letter-types', LetterTypeController::class)->except(['show']);
            Route::resource('users', UserManagementController::class);


            Route::get('/service-hours', [ServiceHourController::class, 'index'])
                ->name('service-hours.index');
            Route::put('/service-hours/{id}', [ServiceHourController::class, 'update'])
                ->name('service-hours.update');
        });
});

/*
|--------------------------------------------------------------------------
| FALLBACK (ANTI NYASAR)
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    abort(404);
});
