<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RegistrationController;

// Routes publiques
Route::get('/', function () {
    return redirect('/login');
});

// Route auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route ladmin
Route::middleware(['admin'])->prefix('admin')->group(function () {


    Route::get('/', function () {
        return redirect()->route('events.index');
    })->name('admin.dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('events', EventController::class);
    Route::get('/registrations', [RegistrationController::class, 'index'])->name('admin.registrations.index');
});
// Route luser
Route::middleware(['user'])->group(function () {
    Route::get('/events', [UserController::class, 'events'])->name('user.events');
    Route::get('/events/{id}', [UserController::class, 'show'])->name('user.event.show');

    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('user.event.register');
    Route::get('/my-registrations', [UserController::class, 'myRegistrations'])->name('user.registrations');
    Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy'])->name('user.registration.cancel');
});
