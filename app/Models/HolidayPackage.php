<?php

namespace App\Models;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Support\HolidayPackageImages;
use Database\Factories\HolidayPackageFactory;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LogicException;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'slug', 'category', 'title', 'short_description', 'overview',
    'destination', 'travel_period', 'duration', 'target_audience',
    'highlights', 'activities', 'inclusions', 'exclusions', 'itinerary',
    'participation_details', 'important_information', 'pricing_information',
    'price_type', 'price_amount', 'currency', 'cover_image', 'cover_image_alt',
    'gallery_images', 'status', 'is_featured', 'published_at', 'sort_order',
    'seo_title', 'seo_description',
])]
class HolidayPackage extends Model
{
    /** @use HasFactory<HolidayPackageFactory> */
    use HasFactory;

    use HasTranslations {
        setAttribute as protected setTranslatableAttribute;
        setTranslation as protected setPackageTranslation;
    }
    use SoftDeletes;

    public const array TRANSLATED_SCALARS = [
        'title', 'short_description', 'overview', 'destination', 'travel_period',
        'duration', 'target_audience', 'participation_details',
        'important_information', 'pricing_information', 'cover_image_alt',
        'seo_title', 'seo_description',
    ];

    public const array TRANSLATED_LISTS = [
        'highlights', 'activities', 'inclusions', 'exclusions', 'itinerary',
    ];

    public $translatable = [...self::TRANSLATED_SCALARS, ...self::TRANSLATED_LISTS];

    protected $attributes = [
        'status' => 'draft',
        'price_type' => 'on_request',
        'is_featured' => false,
        'sort_order' => 0,
    ];

    protected function casts(): array
    {
        // HasTranslations manages its own JSON casts, including translated lists.
        return [
            'category' => HolidayPackageCategory::class,
            'status' => HolidayPackageStatus::class,
            'price_type' => HolidayPackagePriceType::class,
            'is_featured' => 'boolean',
            'price_amount' => 'decimal:2',
            'published_at' => 'datetime',
            'gallery_images' => 'array',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $package): void {
            if (filled($package->slug)) {
                return;
            }

            $title = $package->getTranslation('title', 'en', false) ?? '';
            $base = Str::limit(Str::slug($title) ?: 'holiday-package', 240, '');
            $slug = $base;
            $suffix = 2;

            // Deleted packages retain their URLs, including for a later restore.
            while (static::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            $package->slug = $slug;
        });

        static::updating(function (self $package): void {
            if ($package->isDirty('slug')) {
                throw new LogicException('A holiday package slug cannot be changed after creation.');
            }
        });
    }

    public function setAttribute($key, $value)
    {
        if ($this->isTranslatableAttribute($key)) {
            // Optional translated sections can remain SQL NULL, rather than {"en":null}.
            if ($value === null) {
                $this->attributes[$key] = null;

                return $this;
            }

            // An empty localized list is still a list in the current locale.
            if (in_array($key, self::TRANSLATED_LISTS, true) && is_array($value) && array_is_list($value)) {
                return $this->setTranslation($key, $this->getLocale(), $value);
            }
        }

        return $this->setTranslatableAttribute($key, $value);
    }

    public function setTranslation(string $key, string $locale, $value): self
    {
        if ($value !== null && in_array($key, self::TRANSLATED_LISTS, true)) {
            if (! is_array($value) || ! array_is_list($value) || array_any($value, fn ($item) => ! is_string($item))) {
                throw new InvalidArgumentException('A translated package list must contain plain-text strings.');
            }
        } elseif ($value !== null && in_array($key, self::TRANSLATED_SCALARS, true) && ! is_string($value)) {
            throw new InvalidArgumentException('A translated package scalar must be a string.');
        }

        return $this->setPackageTranslation($key, $locale, $value);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where($this->qualifyColumn('status'), HolidayPackageStatus::Published)
            ->whereNotNull($this->qualifyColumn('published_at'))
            ->where($this->qualifyColumn('published_at'), '<=', now())
            ->whereNull($this->getQualifiedDeletedAtColumn());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->published()->where($this->qualifyColumn('is_featured'), true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy($this->qualifyColumn('sort_order'))->orderBy($this->qualifyColumn('id'));
    }

    public function scopeCategory(Builder $query, HolidayPackageCategory|string $category): Builder
    {
        $category = is_string($category) ? HolidayPackageCategory::from($category) : $category;

        return $query->where($this->qualifyColumn('category'), $category);
    }

    public function validatePricing(): void
    {
        $priced = $this->price_type !== HolidayPackagePriceType::OnRequest;
        Validator::make([
            'price_amount' => $this->price_amount,
            'currency' => $this->currency,
        ], [
            'price_amount' => [$priced ? 'required' : 'nullable', 'numeric', 'gt:0', 'max:9999999999.99'],
            'currency' => [$priced ? 'required' : 'nullable', 'string', 'regex:/^[A-Z]{3}$/'],
        ], __('packages.validation'), [
            'price_amount' => __('packages.fields.price_amount'),
            'currency' => __('packages.fields.currency'),
        ])->validate();
    }

    public function validateForPublication(): void
    {
        $this->validatePricing();
        $rules = [];
        $labels = [];
        foreach (['en', 'de'] as $locale) {
            foreach (['title' => 255, 'short_description' => 1000, 'overview' => 20000] as $field => $max) {
                $rules[$field.'.'.$locale] = ['required', 'string', 'max:'.$max];
                $labels[$field.'.'.$locale] = __('packages.fields.'.$field).' ('.strtoupper($locale).')';
            }
            if (filled($this->cover_image)) {
                $rules['cover_image_alt.'.$locale] = ['required', 'string', 'max:255'];
                $labels['cover_image_alt.'.$locale] = __('packages.fields.cover_image_alt').' ('.strtoupper($locale).')';
            }
            $rules['gallery_images.*.alt.'.$locale] = ['required', 'string', 'max:255'];
            $labels['gallery_images.*.alt.'.$locale] = __('packages.fields.gallery_images').' ('.strtoupper($locale).')';
        }

        Validator::make([
            'title' => $this->getTranslations('title'),
            'short_description' => $this->getTranslations('short_description'),
            'overview' => $this->getTranslations('overview'),
            'cover_image_alt' => $this->getTranslations('cover_image_alt'),
            'gallery_images' => $this->gallery_images ?? [],
        ], $rules, __('packages.validation'), $labels)->validate();

        HolidayPackageImages::validate($this->attributesToArray());
    }

    public function publish(?DateTimeInterface $date = null): void
    {
        $this->validateForPublication();
        $this->fill([
            'status' => HolidayPackageStatus::Published,
            'published_at' => $date ?? $this->published_at ?? now(),
        ])->save();
    }

    public function unpublish(): void
    {
        $this->fill(['status' => HolidayPackageStatus::Draft, 'published_at' => null])->save();
    }
}
