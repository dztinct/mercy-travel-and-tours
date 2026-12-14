<?php

namespace App\Providers;

use App\Http\Middleware\SetLocale;
use App\Models\HolidayPackage;
use App\Observers\HolidayPackageObserver;
use App\Policies\HolidayPackagePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(HolidayPackage::class, HolidayPackagePolicy::class);
        HolidayPackage::observe(HolidayPackageObserver::class);
        Livewire::addPersistentMiddleware([SetLocale::class]);
    }
}
