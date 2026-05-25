<?php

use App\Http\Controllers\ImpersonateController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Appointments (students book, counsellors manage)
Route::middleware('auth')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');

    // Student only — must be before {appointment} wildcard
    Route::middleware('role:student')->group(function () {
        Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    });

    // Counsellor only
    Route::middleware('role:counsellor')->group(function () {
        Route::patch('/appointments/{appointment}/approve', [AppointmentController::class, 'approve'])->name('appointments.approve');
        Route::patch('/appointments/{appointment}/reject', [AppointmentController::class, 'reject'])->name('appointments.reject');
        Route::patch('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::get('/appointments/{appointment}/notes', [AppointmentController::class, 'notes'])->name('appointments.notes');
        Route::put('/appointments/{appointment}/notes', [AppointmentController::class, 'saveNotes'])->name('appointments.notes.save');
    });

    // Show — after all named sub-routes
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
});

// Student history
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{appointment}', [HistoryController::class, 'show'])->name('history.show');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('announcements', AnnouncementController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('/announcements/{announcement}/deactivate', [AnnouncementController::class, 'deactivate'])->name('announcements.deactivate');
    Route::patch('/announcements/{announcement}/activate', [AnnouncementController::class, 'activate'])->name('announcements.activate');
    Route::post('/impersonate/{user}', [ImpersonateController::class, 'impersonate'])->name('impersonate');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// Stop impersonating (available to any auth user who is impersonating)
Route::middleware('auth')->post('/stop-impersonating', [ImpersonateController::class, 'stopImpersonating'])->name('impersonate.stop');

require __DIR__.'/auth.php';
