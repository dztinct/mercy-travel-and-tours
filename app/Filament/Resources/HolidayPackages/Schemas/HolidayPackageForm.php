<?php

namespace App\Filament\Resources\HolidayPackages\Schemas;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use App\Support\HolidayPackageImages;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class HolidayPackageForm
{
    private const array MODEL_FIELDS = [
        'category', 'price_type', 'price_amount', 'currency', 'cover_image',
        'gallery_images', 'status', 'is_featured', 'published_at', 'sort_order',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('package')->columnSpanFull()->tabs([
                Tab::make(__('packages.cms.general'))->schema([
                    Section::make(__('packages.cms.general'))->schema([
                        Select::make('category')->validationMessages(__('packages.validation'))->label(__('packages.fields.category'))
                            ->options(self::options(HolidayPackageCategory::cases()))->required(),
                        TextInput::make('slug')->validationMessages(__('packages.validation'))->label(__('packages.fields.slug'))
                            ->disabled()->dehydrated(false)->helperText(__('packages.cms.stable_slug')),
                    ])->columns(2),
                ]),
                self::languageTab('en', 'English'),
                self::languageTab('de', 'Deutsch'),
                Tab::make(__('packages.cms.media'))->schema([
                    Section::make(__('packages.fields.cover_image'))->schema([
                        self::imageUpload('cover_image', 'covers')->label(__('packages.fields.cover_image')),
                        ...array_map(fn ($locale) => TextInput::make('translations.'.$locale.'.cover_image_alt')->validationMessages(__('packages.validation'))
                            ->label(__('packages.fields.cover_image_alt').' ('.strtoupper($locale).')')->maxLength(255)
                            ->required(fn (Get $get) => self::isPublishing($get) && filled($get('data.cover_image', isAbsolute: true))), ['en', 'de']),
                    ]),
                    Section::make(__('packages.fields.gallery_images'))->schema([
                        Repeater::make('gallery_images')->validationMessages(__('packages.validation'))->label(__('packages.fields.gallery_images'))
                            ->defaultItems(0)->maxItems(10)->reorderable()->schema([
                                self::imageUpload('path', 'gallery')->label(__('packages.cms.image'))->required(),
                                TextInput::make('alt.en')->validationMessages(__('packages.validation'))->label(__('packages.cms.alt_en'))->maxLength(255)
                                    ->required(fn (Get $get) => self::isPublishing($get)),
                                TextInput::make('alt.de')->validationMessages(__('packages.validation'))->label(__('packages.cms.alt_de'))->maxLength(255)
                                    ->required(fn (Get $get) => self::isPublishing($get)),
                            ])->columns(2)->columnSpanFull(),
                    ]),
                ]),
                Tab::make(__('packages.cms.pricing'))->schema([
                    Section::make(__('packages.cms.pricing'))->schema([
                        Select::make('price_type')->validationMessages(__('packages.validation'))->label(__('packages.fields.price_type'))
                            ->options(self::options(HolidayPackagePriceType::cases()))
                            ->default(HolidayPackagePriceType::OnRequest->value)->live()->required(),
                        TextInput::make('price_amount')->validationMessages(__('packages.validation'))->label(__('packages.fields.price_amount'))
                            ->numeric()->minValue(0.01)->maxValue(9999999999.99)
                            ->required(fn (Get $get) => $get('price_type') !== HolidayPackagePriceType::OnRequest->value)
                            ->visible(fn (Get $get) => $get('price_type') !== HolidayPackagePriceType::OnRequest->value),
                        TextInput::make('currency')->validationMessages(__('packages.validation'))->label(__('packages.fields.currency'))
                            ->length(3)->regex('/^[A-Z]{3}$/')->placeholder('EUR')
                            ->required(fn (Get $get) => $get('price_type') !== HolidayPackagePriceType::OnRequest->value)
                            ->visible(fn (Get $get) => $get('price_type') !== HolidayPackagePriceType::OnRequest->value),
                    ])->columns(3),
                ]),
                Tab::make(__('packages.cms.publication'))->schema([
                    Section::make(__('packages.cms.publication'))->schema([
                        Select::make('status')->validationMessages(__('packages.validation'))->label(__('packages.fields.status'))
                            ->options(self::options(HolidayPackageStatus::cases()))
                            ->default(HolidayPackageStatus::Draft->value)->live()->required(),
                        DateTimePicker::make('published_at')->validationMessages(__('packages.validation'))->label(__('packages.fields.published_at'))
                            ->timezone(config('app.timezone'))->seconds(false)
                            ->helperText(__('packages.cms.publication_help', ['timezone' => config('app.timezone')])),
                        Toggle::make('is_featured')->label(__('packages.fields.is_featured'))->default(false),
                        TextInput::make('sort_order')->validationMessages(__('packages.validation'))->label(__('packages.fields.sort_order'))
                            ->integer()->minValue(0)->maxValue(4294967295)->default(0)->required(),
                    ])->columns(2),
                ]),
                Tab::make('SEO')->schema([
                    ...array_map(fn ($locale) => Section::make(strtoupper($locale))->schema([
                        TextInput::make('translations.'.$locale.'.seo_title')->validationMessages(__('packages.validation'))->label(__('packages.fields.seo_title'))->maxLength(255),
                        Textarea::make('translations.'.$locale.'.seo_description')->validationMessages(__('packages.validation'))->label(__('packages.fields.seo_description'))->maxLength(1000),
                    ]), ['en', 'de']),
                ]),
            ]),
        ]);
    }

    private static function languageTab(string $locale, string $label): Tab
    {
        $scalars = array_diff(HolidayPackage::TRANSLATED_SCALARS, ['cover_image_alt', 'seo_title', 'seo_description']);
        $shortFields = ['title', 'destination', 'travel_period', 'duration', 'target_audience'];

        return Tab::make($label)->schema([
            Section::make(__('packages.cms.content'))->schema(array_map(function ($field) use ($locale, $shortFields) {
                $component = in_array($field, $shortFields, true)
                    ? TextInput::make('translations.'.$locale.'.'.$field)->validationMessages(__('packages.validation'))->maxLength(255)
                    : Textarea::make('translations.'.$locale.'.'.$field)->validationMessages(__('packages.validation'))->rows($field === 'overview' ? 6 : 3)
                        ->maxLength($field === 'short_description' ? 1000 : 20000);

                return $component->label(__('packages.fields.'.$field))
                    ->required(fn (Get $get) => in_array($field, ['title', 'short_description', 'overview'], true) && self::isPublishing($get));
            }, array_values($scalars))),
            Section::make(__('packages.cms.lists'))->schema(array_map(fn ($field) => Repeater::make('translations.'.$locale.'.'.$field)->validationMessages(__('packages.validation'))
                ->label(__('packages.fields.'.$field))->defaultItems(0)->maxItems(50)
                ->schema([Textarea::make('text')->validationMessages(__('packages.validation'))->label(__('packages.cms.item'))->required()->maxLength(5000)->rows(2)]), HolidayPackage::TRANSLATED_LISTS)),
        ]);
    }

    public static function imageUpload(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)->validationMessages(__('packages.validation'))->disk('public')->visibility('public')
            ->directory('holiday-packages/'.$directory)->image()
            ->acceptedFileTypes(HolidayPackageImages::MIME_TYPES)
            ->maxFiles(1)
            ->maxSize(HolidayPackageImages::MAX_KILOBYTES)
            ->rules(['mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'dimensions:max_width=8000,max_height=8000'])
            ->preventFilePathTampering(allowFilePathUsing: fn (string $file, ?HolidayPackage $record): bool => in_array($file, HolidayPackageImages::paths($record), true))
            ->helperText(__('packages.cms.image_help'));
    }

    private static function isPublishing(Get $get): bool
    {
        return $get('data.status', isAbsolute: true) === HolidayPackageStatus::Published->value;
    }

    public static function options(array $cases): array
    {
        $options = [];
        foreach ($cases as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public static function fromRecord(HolidayPackage $record): array
    {
        $state = Arr::only($record->attributesToArray(), self::MODEL_FIELDS);
        $state['slug'] = $record->slug;
        $state['published_at'] = $record->published_at?->format('Y-m-d H:i:s');
        foreach (['en', 'de'] as $locale) {
            foreach ($record->translatable as $field) {
                $value = $record->getTranslation($field, $locale, false);
                $state['translations'][$locale][$field] = in_array($field, HolidayPackage::TRANSLATED_LISTS, true)
                    ? array_map(fn ($text) => ['text' => $text], $value ?? [])
                    : ($value ?? '');
            }
        }

        return $state;
    }

    public static function toModel(array $state, ?HolidayPackage $record = null): array
    {
        $data = Arr::only($state, self::MODEL_FIELDS);
        foreach ([...HolidayPackage::TRANSLATED_SCALARS, ...HolidayPackage::TRANSLATED_LISTS] as $field) {
            $list = in_array($field, HolidayPackage::TRANSLATED_LISTS, true);
            foreach (['en', 'de'] as $locale) {
                $value = $state['translations'][$locale][$field] ?? ($list ? [] : '');
                $data[$field][$locale] = $list ? array_values(array_column($value ?? [], 'text')) : $value;
            }
            if (blank($data[$field]['en']) && blank($data[$field]['de'])) {
                $data[$field] = null;
            }
        }
        $data['gallery_images'] = array_values(array_map(fn ($image) => [
            'path' => $image['path'],
            'alt' => ['en' => $image['alt']['en'] ?? '', 'de' => $image['alt']['de'] ?? ''],
        ], $data['gallery_images'] ?? []));
        if (($data['price_type'] ?? null) === HolidayPackagePriceType::OnRequest->value) {
            $data['price_amount'] = null;
            $data['currency'] = null;
        }
        if (($data['status'] ?? null) === HolidayPackageStatus::Published->value && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        $candidate = $record ? clone $record : new HolidayPackage;
        $candidate->fill($data);
        try {
            if ($candidate->status === HolidayPackageStatus::Published) {
                $candidate->validateForPublication();
            } else {
                $candidate->validatePricing();
                HolidayPackageImages::validate($data);
            }
        } catch (ValidationException $exception) {
            $errors = [];
            foreach ($exception->errors() as $key => $messages) {
                $parts = explode('.', $key);
                $path = in_array($parts[0], $candidate->translatable, true)
                    ? 'translations.'.($parts[1] ?? 'en').'.'.$parts[0]
                    : $key;
                $errors['data.'.$path] = $messages;
            }
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }
}
