<?php

namespace App\Filament\Resources\HolidayPackages\Schemas;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class HolidayPackageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('packages.cms.general'))->columns(3)->schema([
                TextEntry::make('slug')->label(__('packages.fields.slug')),
                TextEntry::make('category')->label(__('packages.fields.category'))->formatStateUsing(fn (HolidayPackageCategory $state) => $state->label()),
                TextEntry::make('status')->label(__('packages.fields.status'))->formatStateUsing(fn (HolidayPackageStatus $state) => $state->label()),
                TextEntry::make('is_featured')->label(__('packages.fields.is_featured'))->formatStateUsing(fn ($state) => $state ? __('packages.cms.yes') : __('packages.cms.no')),
                TextEntry::make('sort_order')->label(__('packages.fields.sort_order')),
                TextEntry::make('published_at')->label(__('packages.fields.published_at'))->dateTime(),
                TextEntry::make('price_type')->label(__('packages.fields.price_type'))->formatStateUsing(fn (HolidayPackagePriceType $state) => $state->label()),
                TextEntry::make('price_amount')->label(__('packages.fields.price_amount')),
                TextEntry::make('currency')->label(__('packages.fields.currency')),
                ImageEntry::make('cover_image')->label(__('packages.fields.cover_image'))->disk('public')
                    ->alt(fn (HolidayPackage $record) => $record->getTranslation('cover_image_alt', app()->getLocale()) ?? ''),
            ])->columnSpanFull(),
            Tabs::make('translations')->columnSpanFull()->tabs(array_map(fn ($locale) => Tab::make($locale === 'en' ? 'English' : 'Deutsch')->schema([
                ...array_map(fn ($field) => TextEntry::make($locale.'_'.$field)->label(__('packages.fields.'.$field))
                    ->state(fn (HolidayPackage $record) => $record->getTranslation($field, $locale, false))
                    ->listWithLineBreaks(in_array($field, HolidayPackage::TRANSLATED_LISTS, true)), [...HolidayPackage::TRANSLATED_SCALARS, ...HolidayPackage::TRANSLATED_LISTS]),
            ]), ['en', 'de'])),
            Section::make(__('packages.fields.gallery_images'))->columnSpanFull()->schema([
                RepeatableEntry::make('gallery_images')->hiddenLabel()->schema([
                    ImageEntry::make('path')->label(__('packages.cms.image'))->disk('public')
                        ->alt(fn (Get $get) => $get('alt.'.app()->getLocale()) ?? ''),
                    TextEntry::make('alt.en')->label(__('packages.cms.alt_en')),
                    TextEntry::make('alt.de')->label(__('packages.cms.alt_de')),
                ])->columns(3),
            ]),
        ]);
    }
}
