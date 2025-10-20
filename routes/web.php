<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailControl;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HomeController; // ✅ NEW: Import HomeController

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// ✅ Homepage route using HomeController, view remains 'index'
Route::get('/', [HomeController::class, 'index'])->name('home');

// Optional user page
Route::get('/user', function () {
    return view('template.user-flow');
})->name('user.flow');


// Dashboard (protected route)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Send newsletter email
Route::post('/newsletter', [EmailControl::class, 'sendNewsletter'])->name('newsletter.send');

// Appointment route (auth required)
Route::get('/appoint', [Appointment::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('appoint');

// Profile routes (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::view('/template/user-flow', 'template.user-flow');



Route::post('/book-appointment', [AppointmentController::class, 'store'])->name('book.appointment');
Route::get('/admin/appointments', [AppointmentController::class, 'index'])->middleware(['auth'])->name('admin.appointments');
Route::delete('/admin/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointment.delete');
Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard');
Route::get('/staff/dashboard', function () {
    return view('staff.dashboard');
})->name('staff.dashboard');
