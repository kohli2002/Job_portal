<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\SavedJobController;

use App\Http\Controllers\Candidate\CandidateDashboardController;
use App\Http\Controllers\Company\CompanyDashboardController;
use App\Http\Controllers\Company\CompanyJobController;

use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('home.index'))->name('home');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');


/*
|--------------------------------------------------------------------------
| CANDIDATE
|--------------------------------------------------------------------------
*/

Route::prefix('candidate')->name('candidate.')->group(function () {

    // 🔓 Guest
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showCandidateLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'candidateLogin'])->name('login.post');

        Route::get('/register', [AuthController::class, 'showCandidateRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'candidateRegister'])->name('register.post');
    });

    // 🔐 Authenticated Candidate
    Route::middleware(['auth', 'role:candidate'])->group(function () {

        Route::get('/dashboard', [CandidateDashboardController::class, 'dashboard'])->name('dashboard');

        Route::get('/applications', [CandidateDashboardController::class, 'applications'])->name('applications');

        Route::get('/saved-jobs', [CandidateDashboardController::class, 'savedJobs'])->name('saved-jobs');

        Route::get('/profile', [CandidateDashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [CandidateDashboardController::class, 'updateProfile'])->name('profile.update');

        Route::post('/change-password', [CandidateDashboardController::class, 'changePassword'])->name('change-password');

        // ── NEW: Job Alerts ──────────────────────────────────────────────
        Route::get('/job-alerts',       [CandidateDashboardController::class, 'jobAlerts'])->name('job-alerts');
        Route::post('/job-alerts',      [CandidateDashboardController::class, 'saveJobAlerts'])->name('job-alerts.save');

        // ── NEW: Settings ────────────────────────────────────────────────
        Route::get('/settings',         [CandidateDashboardController::class, 'settings'])->name('settings');
        Route::post('/settings',        [CandidateDashboardController::class, 'saveSettings'])->name('settings.save');
        Route::post('/delete-account',  [CandidateDashboardController::class, 'deleteAccount'])->name('delete-account');
    });
});


/*
|--------------------------------------------------------------------------
| COMPANY
|--------------------------------------------------------------------------
*/

Route::prefix('company')->name('company.')->group(function () {

    // 🔓 Guest
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showCompanyLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'companyLogin'])->name('login.post');

        Route::get('/register', [AuthController::class, 'showCompanyRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'companyRegister'])->name('register.post');
    });

    // 🔐 Authenticated Company
    Route::middleware(['auth', 'role:company'])->group(function () {

        Route::get('/dashboard', [CompanyDashboardController::class, 'dashboard'])->name('dashboard');

        Route::get('/profile', [CompanyDashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [CompanyDashboardController::class, 'updateProfile'])->name('profile.update');

        Route::get('/analytics', [CompanyDashboardController::class, 'analytics'])->name('analytics');

        Route::get('/applicants', [CompanyDashboardController::class, 'applicants'])->name('applicants');
        Route::get('/jobs/{job}/applicants', [CompanyDashboardController::class, 'jobApplicants'])->name('job-applicants');
        Route::get('/jobs-list', [CompanyDashboardController::class, 'jobs'])
        ->name('jobs-list');


        /*
        |--------------------------------------------------------------------------
        | COMPANY JOB CRUD
        |--------------------------------------------------------------------------
        */

        Route::prefix('jobs')->name('jobs.')->group(function () {

            Route::get('/', [CompanyJobController::class, 'index'])->name('index');

            Route::get('/create', [CompanyJobController::class, 'create'])->name('create');

            Route::post('/', [CompanyJobController::class, 'store'])->name('store');

            Route::get('/{job}/edit', [CompanyJobController::class, 'edit'])->name('edit');

            Route::put('/{job}', [CompanyJobController::class, 'update'])->name('update');

            Route::delete('/{job}', [CompanyJobController::class, 'destroy'])->name('destroy');
        });
    });
});


/*
|--------------------------------------------------------------------------
| APPLICATIONS (Candidate + Company)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');

    Route::delete('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])->name('applications.withdraw');

    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');

    Route::post('/applications/bulk-status', [ApplicationController::class, 'bulkUpdateStatus'])->name('applications.bulk-status');

    Route::get('/applications/{application}/resume', [ApplicationController::class, 'downloadResume'])->name('applications.resume');

    Route::post('/applications/{application}/note', [ApplicationController::class, 'addNote'])->name('applications.note');
});


/*
|--------------------------------------------------------------------------
| SAVED JOBS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/jobs/{job}/save', [SavedJobController::class, 'toggle'])->name('jobs.save');

    Route::delete('/jobs/{job}/unsave', [SavedJobController::class, 'destroy'])->name('jobs.unsave');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');

    Route::get('/companies', [AdminController::class, 'companies'])->name('companies');

    Route::get('/candidates', [AdminController::class, 'candidates'])->name('candidates');

    Route::delete('/jobs/{job}', [AdminController::class, 'deleteJob'])->name('jobs.delete');

    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
