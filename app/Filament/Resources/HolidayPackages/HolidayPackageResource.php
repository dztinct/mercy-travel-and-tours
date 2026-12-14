<?php

namespace App\Filament\Resources\HolidayPackages;

use App\Filament\Resources\HolidayPackages\Pages\CreateHolidayPackage;
use App\Filament\Resources\HolidayPackages\Pages\EditHolidayPackage;
use App\Filament\Resources\HolidayPackages\Pages\ListHolidayPackages;
use App\Filament\Resources\HolidayPackages\Pages\ViewHolidayPackage;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageForm;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageInfolist;
use App\Filament\Resources\HolidayPackages\Tables\HolidayPackagesTable;
use App\Models\HolidayPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HolidayPackageResource extends Resource
{
    protected static ?string $model = HolidayPackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    protected static bool $isGloballySearchable = false;

    public static function getModelLabel(): string
    {
        return __('packages.cms.package');
    }

    public static function getPluralModelLabel(): string
    {
        return __('packages.cms.packages');
    }

    public static function form(Schema $schema): Schema
    {
        return HolidayPackageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HolidayPackageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HolidayPackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHolidayPackages::route('/'),
            'create' => CreateHolidayPackage::route('/create'),
            'view' => ViewHolidayPackage::route('/{record}'),
            'edit' => EditHolidayPackage::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
