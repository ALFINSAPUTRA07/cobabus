<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Auth;

// ===================
// Halaman utama publik
// ===================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ===================
// Dashboard umum -> redirect sesuai role
// ===================
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect()->route('dashboard.admin'),
        default => redirect()->route('dashboard.user'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// ===================
// Group route untuk user login
// ===================
Route::middleware(['auth'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware(RoleMiddleware::class . ':admin')
        ->name('dashboard.admin');

    // Dashboard User
    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->middleware(RoleMiddleware::class . ':user')
        ->name('dashboard.user');

    // Settings
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // ===================
    // Halaman untuk User
    // ===================
    Route::middleware([RoleMiddleware::class . ':user'])->group(function () {
        Route::get('/home', [UserController::class, 'index'])->name('user.home');
        Route::get('/jadwal', [UserController::class, 'jadwal'])->name('user.jadwal');

        Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
        Route::get('/pembayaran/{booking_id}', [PaymentController::class, 'create'])->name('pembayaran.create');
        Route::post('/pembayaran', [PaymentController::class, 'store'])->name('pembayaran.store');
        // Route::get('/status', function () {
        //     $bookings = Auth::user()->bookings()->with('schedule')->get();
        //     return view('user.status', compact('bookings'));
        // })->name('user.status');
        Route::get('/status', [StatusController::class, 'index'])->name('user.status');

    });

    // ===================
    // Halaman untuk Admin
    // ===================
    Route::middleware([RoleMiddleware::class . ':admin'])->group(function () {
        Route::get('/admin', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });

});

require __DIR__ . '/auth.php';
