<?php

namespace App\Filament\Resources\HolidayPackages\Actions;

use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class HolidayPackageActions
{
    public static function publish(): Action
    {
        return Action::make('publish')->label(__('packages.cms.publish'))->color('warning')
            ->authorize('publish')->visible(fn (HolidayPackage $record) => ! $record->trashed() && $record->status === HolidayPackageStatus::Draft)
            ->requiresConfirmation()->schema([
                DateTimePicker::make('published_at')->label(__('packages.fields.published_at'))
                    ->default(fn (HolidayPackage $record) => $record->published_at ?? now())
                    ->timezone(config('app.timezone'))->seconds(false)
                    ->helperText(__('packages.cms.publication_help', ['timezone' => config('app.timezone')])),
            ])->action(function (HolidayPackage $record, array $data, Component $livewire): void {
                Gate::authorize('publish', $record);
                try {
                    $record->publish(filled($data['published_at'] ?? null) ? Carbon::parse($data['published_at']) : null);
                } catch (ValidationException $exception) {
                    Notification::make()->danger()->title(__('packages.cms.publish_invalid'))
                        ->body(implode(' ', array_map(fn ($messages) => $messages[0], $exception->errors())))
                        ->send();
                    throw $exception;
                }
                self::refreshEditingForm($livewire, ['status', 'published_at']);
                Notification::make()->success()->title(__('packages.cms.published'))->send();
            });
    }

    public static function unpublish(): Action
    {
        return Action::make('unpublish')->label(__('packages.cms.unpublish'))->color('gray')
            ->authorize('unpublish')->visible(fn (HolidayPackage $record) => ! $record->trashed() && $record->status === HolidayPackageStatus::Published)
            ->requiresConfirmation()->action(function (HolidayPackage $record, Component $livewire): void {
                Gate::authorize('unpublish', $record);
                $record->unpublish();
                self::refreshEditingForm($livewire, ['status', 'published_at']);
                Notification::make()->success()->title(__('packages.cms.unpublished'))->send();
            });
    }

    public static function feature(): Action
    {
        return Action::make('feature')->label(fn (HolidayPackage $record) => __('packages.cms.'.($record->is_featured ? 'unfeature' : 'feature')))
            ->authorize('feature')->visible(fn (HolidayPackage $record) => ! $record->trashed())
            ->action(function (HolidayPackage $record, Component $livewire): void {
                Gate::authorize('feature', $record);
                $record->update(['is_featured' => ! $record->is_featured]);
                self::refreshEditingForm($livewire, ['is_featured']);
            });
    }

    private static function refreshEditingForm(Component $livewire, array $fields): void
    {
        if ($livewire instanceof EditRecord) {
            $livewire->getRecord()->refresh();
            // Preserve unsaved content while synchronizing fields changed by actions.
            $livewire->refreshFormData($fields);
        }
    }
}
