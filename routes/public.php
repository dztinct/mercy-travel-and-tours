<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HolidayPackageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

// Shared implementations and logical names; locale prefixes are defined in web.php.
Route::get('/', HomeController::class)->name('home');
Route::get('/services', PublicPageController::class)->name('services');
Route::get('/holiday-packages', [HolidayPackageController::class, 'index'])->name('packages.index');
Route::get('/holiday-packages/{slug}', [HolidayPackageController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('packages.show');
Route::get('/about', PublicPageController::class)->name('about');
Route::get('/contact', PublicPageController::class)->name('contact');
Route::get('/booking-enquiry', EnquiryController::class)->name('enquiry');
Route::get('/faq', PublicPageController::class)->name('faq');
Route::get('/impressum', PublicPageController::class)->name('impressum');
Route::get('/privacy-policy', PublicPageController::class)->name('privacy');
