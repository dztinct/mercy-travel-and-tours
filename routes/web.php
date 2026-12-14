<?php

use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::middleware('locale')->name('en.')->group(__DIR__.'/public.php');

Route::middleware('locale')->prefix('de')->name('de.')->group(__DIR__.'/public.php');
