<?php

namespace App\Filament\Resources\HolidayPackages\Pages;

use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHolidayPackages extends ListRecords
{
    protected static string $resource = HolidayPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
