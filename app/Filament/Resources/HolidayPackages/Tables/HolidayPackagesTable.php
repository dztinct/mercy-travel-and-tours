<?php

namespace App\Filament\Resources\HolidayPackages\Tables;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackageStatus;
use App\Filament\Resources\HolidayPackages\Actions\HolidayPackageActions;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageForm;
use App\Models\HolidayPackage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HolidayPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort(fn (Builder $query) => $query->ordered())
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')->label(__('packages.fields.title'))
                    ->getStateUsing(fn (HolidayPackage $record) => $record->title ?: __('packages.cms.untitled'))
                    ->searchable(['title->en', 'title->de', 'slug'])->forceSearchCaseInsensitive(),
                TextColumn::make('category')->label(__('packages.fields.category'))
                    ->formatStateUsing(fn (HolidayPackageCategory $state) => $state->label()),
                TextColumn::make('status')->label(__('packages.fields.status'))->badge()
                    ->formatStateUsing(fn (HolidayPackageStatus $state) => $state->label())
                    ->color(fn (HolidayPackageStatus $state) => $state === HolidayPackageStatus::Published ? 'success' : 'gray'),
                IconColumn::make('is_featured')->label(__('packages.fields.is_featured'))->boolean(),
                TextColumn::make('sort_order')->label(__('packages.fields.sort_order'))->sortable(),
                TextColumn::make('published_at')->label(__('packages.fields.published_at'))->dateTime()->sortable(),
                TextColumn::make('slug')->label(__('packages.fields.slug'))->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')->label(__('packages.fields.category'))->options(HolidayPackageForm::options(HolidayPackageCategory::cases())),
                SelectFilter::make('status')->label(__('packages.fields.status'))->options(HolidayPackageForm::options(HolidayPackageStatus::cases())),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                HolidayPackageActions::publish(),
                HolidayPackageActions::unpublish(),
                HolidayPackageActions::feature(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorizeIndividualRecords('delete'),
                    RestoreBulkAction::make()->authorizeIndividualRecords('restore'),
                    ForceDeleteBulkAction::make()->authorizeIndividualRecords('forceDelete'),
                ]),
            ]);
    }
}
