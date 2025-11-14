<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [SubscriptionController::class, 'create'])
    ->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/subscription/{subscription}', [SubscriptionController::class, 'show'])
    ->middleware(['auth'])->name('subscription.show');
Route::post('/subscribe', [SubscriptionController::class, 'store'])
    ->middleware(['auth'])->name('subscribe.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/subscriptions/{subscription}', [DashboardController::class, 'show'])->name('subscriptions.show');
    Route::patch('/subscriptions/{subscription}', [DashboardController::class, 'update'])->name('subscriptions.update');
});

require __DIR__.'/auth.php';
