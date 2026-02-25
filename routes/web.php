<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontController;
use App\Http\Controllers\CheckoutController;

// Public API (no auth required) for announcements
Route::get('/api/announcements', function () {
    return \App\Models\Announcement::active()
        ->orderByDesc('is_pinned')
        ->orderByDesc('created_at')
        ->take(20)
        ->get()
        ->map(fn ($a) => [
            'id' => $a->id,
            'title' => $a->title,
            'excerpt' => \Str::limit(strip_tags($a->content), 100),
            'type' => $a->type,
            'time_ago' => $a->created_at->diffForHumans(),
        ]);
});

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/tours', [FrontController::class, 'tours'])->name('front.tours');
Route::get('/tours/{tour:slug}', [FrontController::class, 'detail'])->name('front.detail');

Route::get('/destinasi', [FrontController::class, 'destinasi'])->name('front.destinasi');
Route::get('/galeri', [FrontController::class, 'galeri'])->name('front.galeri');
Route::get('/tentang-kami', [FrontController::class, 'tentangKami'])->name('front.tentang_kami');

use App\Http\Controllers\UserDashboardController;

// Dashboard Route
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/booking/{booking:invoice_no}', [UserDashboardController::class, 'show'])->name('dashboard.booking.show');
    Route::get('/dashboard/booking/{booking:invoice_no}/eticket', [UserDashboardController::class, 'eticket'])->name('dashboard.booking.eticket');
    Route::get('/dashboard/booking/{booking:invoice_no}/status', [UserDashboardController::class, 'checkStatus'])->name('dashboard.booking.status');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Checkout Routes — static paths MUST come before {schedule} wildcard
    Route::post('/checkout/validate-voucher', [CheckoutController::class, 'validateVoucher'])->name('checkout.validate-voucher');
    Route::get('/checkout/payment/{booking:invoice_no}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment/{booking:invoice_no}', [CheckoutController::class, 'paymentStore'])->name('checkout.payment.store');
    Route::get('/checkout/success/{booking:invoice_no}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/{schedule}', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/{schedule}', [CheckoutController::class, 'store'])->name('checkout.store');
});

require __DIR__.'/auth.php';
