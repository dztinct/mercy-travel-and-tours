<?php

namespace App\Filament\Resources\HolidayPackages\Pages;

use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageForm;
use Filament\Resources\Pages\CreateRecord;

class CreateHolidayPackage extends CreateRecord
{
    protected static string $resource = HolidayPackageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return HolidayPackageForm::toModel($data);
    }
}
