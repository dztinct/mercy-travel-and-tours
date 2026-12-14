<?php

namespace App\Filament\Resources\HolidayPackages\Pages;

use App\Filament\Resources\HolidayPackages\Actions\HolidayPackageActions;
use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHolidayPackage extends ViewRecord
{
    protected static string $resource = HolidayPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            HolidayPackageActions::publish(),
            HolidayPackageActions::unpublish(),
            HolidayPackageActions::feature(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }
}
