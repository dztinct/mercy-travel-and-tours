<?php

namespace App\Filament\Resources\HolidayPackages\Pages;

use App\Filament\Resources\HolidayPackages\Actions\HolidayPackageActions;
use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageForm;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditHolidayPackage extends EditRecord
{
    protected static string $resource = HolidayPackageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('index');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return HolidayPackageForm::fromRecord($this->getRecord());
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return HolidayPackageForm::toModel($data, $this->getRecord());
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            HolidayPackageActions::publish(),
            HolidayPackageActions::unpublish(),
            HolidayPackageActions::feature(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
