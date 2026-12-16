<?php

namespace App\Filament\Resources\HolidayPackages\Pages;

use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageForm;
use Filament\Resources\Pages\CreateRecord;

class CreateHolidayPackage extends CreateRecord
{
    protected static string $resource = HolidayPackageResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return HolidayPackageForm::toModel($data);
    }
}
