<?php

namespace App\Providers\Filament;

use App\Filament\AvatarProviders\LocalAvatarProvider;
use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\HolidayPackageStats;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->registration(null)
            ->brandName(config('mercy-travel.name'))
            ->brandLogoHeight('3.5rem')
            ->viteTheme('resources/css/filament/admin.css')
            ->defaultAvatarProvider(LocalAvatarProvider::class)
            ->brandLogo(fn () => is_file(public_path('images/brand/logo.svg'))
                ? asset('images/brand/logo.svg')
                : (is_file(public_path('images/brand/logo.png')) ? asset('images/brand/logo.png') : null))
            ->databaseTransactions()
            ->strictAuthorization()
            ->colors([
                'primary' => Color::hex('#08264A'),
                'warning' => Color::hex('#D4A329'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                HolidayPackageStats::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
