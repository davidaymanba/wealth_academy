<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DownloadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Landing Page Routes
Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::post('/subscribe', [LandingPageController::class, 'subscribe'])->name('subscribe');

// Payment Routes
Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('process.payment');

// Download Routes
Route::get('/download/roadmap/{token}', [DownloadController::class, 'downloadRoadmap'])->name('download.roadmap');
Route::get('/download/book/{token}', [DownloadController::class, 'downloadBook'])->name('download.book');

// Webhook for payment processing
Route::post('/webhook/sale', [SaleController::class, 'webhook'])->name('webhook.sale');

// SEO Routes
Route::get('/sitemap.xml', function () {
    return response()->view('sitemap')->header('Content-Type', 'text/xml');
});

Route::get('/robots.txt', function () {
    return response()->view('robots')->header('Content-Type', 'text/plain');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/subscribers', [AdminController::class, 'subscribers'])->name('subscribers');
        Route::get('/sales', [AdminController::class, 'sales'])->name('sales');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::delete('/sales/{id}', [SaleController::class, 'destroy'])->name('sales.destroy');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::get('/subscribers/export', [AdminController::class, 'exportSubscribers'])->name('subscribers.export');
    });
});
