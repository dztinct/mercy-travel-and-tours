<?php

namespace App\Filament\Widgets;

use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Gate;

class HolidayPackageStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return Gate::allows('viewAny', HolidayPackage::class);
    }

    protected function getStats(): array
    {
        Gate::authorize('viewAny', HolidayPackage::class);

        return [
            Stat::make(__('packages.cms.total'), HolidayPackage::count()),
            Stat::make(__('packages.cms.published_count'), HolidayPackage::published()->count()),
            Stat::make(__('packages.cms.draft_count'), HolidayPackage::where('status', HolidayPackageStatus::Draft)->count()),
            Stat::make(__('packages.cms.featured_count'), HolidayPackage::featured()->count()),
        ];
    }
}
