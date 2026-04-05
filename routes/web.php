<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [InquiryController::class, 'store'])->name('contact.store');

// Payment gateway
Route::get('/pricing', [PaymentController::class, 'index'])->name('payment.index');
Route::get('/pricing/{slug}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/pricing/{slug}/confirm', [PaymentController::class, 'confirm'])->name('payment.confirm');
