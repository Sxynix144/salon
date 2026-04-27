<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $totalAppointments = \App\Models\Appointment::count();
        $pendingCount      = \App\Models\Appointment::where('status', 'Pending')->count();
        $completedCount    = \App\Models\Appointment::where('status', 'Completed')->count();
        $totalRevenue      = \App\Models\Payment::where('status', 'Paid')->sum('amount');
        $recentAppointments = \App\Models\Appointment::with(['customer', 'service', 'payment'])
            ->orderByDesc('appointment_date')->take(5)->get();
        return view('dashboard', compact(
            'totalAppointments', 'pendingCount', 'completedCount',
            'totalRevenue', 'recentAppointments'
        ));
    })->name('dashboard');

    // Services
    Route::get('/services',           [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services',          [ServiceController::class, 'store'])->name('services.store');
    Route::patch('/services/{id}',    [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{id}',   [ServiceController::class, 'destroy'])->name('services.destroy');

    // Appointments
    Route::get('/appointments',        [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments',       [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{id}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{id}',[AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Payments
    Route::get('/payments',            [PaymentController::class, 'index'])->name('payments.index');
    Route::patch('/payments/{id}',     [PaymentController::class, 'update'])->name('payments.update');
});

require __DIR__.'/auth.php';