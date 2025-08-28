<?php

use App\Http\Controllers\admin\JobController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobApplicationController;

// ✅ Dashboard Access (verified and blocked)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'blocked'])->name('dashboard');

// ✅ Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jobs', [JobsController::class, 'index'])->name('jobs');
Route::get('/jobs/details/{id}', [JobsController::class, 'detail'])->name('jobDetail');
Route::post('/apply-job/{id}', [JobApplicationController::class, 'applyJob'])->name('applyJob');
Route::post('/job-save', [JobsController::class, 'saveJob'])->name('savedJob');

// ✅ Guest-Only Routes (registration & login)
Route::middleware('guest')->group(function () {
    Route::get('/account/login', [AccountController::class, 'login'])->name('account.login');
    Route::get('/account/registration', [AccountController::class, 'registration'])->name('account.registration');
    Route::post('/account/registration', [AccountController::class, 'storeRegistration'])->name('account.registration.store');
    Route::post('/account/login', [AccountController::class, 'authenticate'])->name('account.authenticate');
});

// ✅ Authenticated Routes (with `blocked` protection)
Route::middleware(['auth', 'blocked'])->group(function () {
 // Profile Management
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile/update', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password/update', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/account/logout', [AccountController::class, 'logout'])->name('account.logout');

//✅ Job Management
    Route::get('/account/create-job', [AccountController::class, 'createJob'])->name('account.createJob');
    Route::post('/account/store-job', [AccountController::class, 'storeJob'])->name('account.storeJob');
    Route::get('/account/my-jobs', [AccountController::class, 'myJobs'])->name('account.myJobs');
    Route::get('/account/my-jobs/edit/{jobId}', [AccountController::class, 'editJob'])->name('account.editJob');
    Route::put('/account/my-jobs/update/{jobListing}', [AccountController::class, 'updateJob'])->name('account.updateJob');
    Route::delete('/account/job/{jobListing}', [AccountController::class, 'deleteJob'])->name('account.deleteJob');

// ✅ Applications & Saved Jobs
    Route::get('/account/my-job-applications', [AccountController::class, 'myJobApplications'])->name('account.myJobApplications');
    Route::delete('/account/remove-job-application', [AccountController::class, 'removeJobApplication'])->name('account.removeJobApplication');
    Route::get('/account/saved-jobs', [AccountController::class, 'savedJobs'])->name('account.savedJobs');
    Route::delete('/account/remove-saved-job', [AccountController::class, 'removeSavedJob'])->name('account.removeSavedJob');
});


// ✅ Profile Routes (extra protection)
Route::middleware(['auth', 'blocked'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Admin Routes — only for admins
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/block', [UserController::class, 'block'])->name('users.block');
    Route::post('/users/{id}/unblock', [UserController::class, 'unblock'])->name('users.unblock');

    // Jobs Routes
    Route::get('jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('jobs/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('jobs/{id}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');
    Route::get('jobs/{id}/activate', [JobController::class, 'activate'])->name('jobs.activate');
    Route::get('jobs/{id}/deactivate', [JobController::class, 'deactivate'])->name('jobs.deactivate');
    Route::get('jobs/{id}/applicants', [JobController::class, 'applicants'])->name('jobs.applicants');
});


// ✅ Auth scaffolding (login, logout, password reset etc.)
require __DIR__.'/auth.php';








