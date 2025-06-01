<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/',[HomeController::class, 'index'])->name('home');



// GUEST ROUTE OR FOR THE USER WHO IS LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/account/login', [AccountController::class, 'login'])->name('account.login');
    Route::get('/account/registration', [AccountController::class, 'registration'])->name('account.registration');
    Route::post('/account/registration', [AccountController::class, 'storeRegistration'])->name('account.registration.store');
    Route::post('/account/login', [AccountController::class, 'authenticate'])->name('account.authenticate');
});

// USER ROUTE WHO IS LOGIN OR AUTHENTICATE(LOGIN USER)

Route::middleware('auth')->group(function () {
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::get('/account/logout', [AccountController::class, 'logout'])->name('account.logout');
    Route::put('/account/profile/update', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password/update', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::get('account/create-job', [AccountController::class, 'createJob'])->name('account.createJob');
    Route::post('/account/store-job', [AccountController::class, 'storeJob'])->name('account.storeJob');
    Route::get('/account/my-jobs', [AccountController::class, 'myJobs'])->name('account.myJobs');




});









